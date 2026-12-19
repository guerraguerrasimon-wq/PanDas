<?php

namespace Tests\Feature;

use App\Contracts\Payments\PaymentGateway;
use App\Models\Carrito;
use App\Models\CustomerAddress;
use App\Models\Mesa;
use App\Models\Product;
use App\Models\Reservacion;
use App\Models\User;
use App\ValueObjects\Payments\PaymentStatus;
use App\ValueObjects\Payments\VerifiedPayment;
use App\Services\OrderCheckoutService;
use App\Services\OrderStatusService;
use App\Services\Payments\PaymentGatewayManager;
use App\Services\ReservationAvailabilityService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class ReservationAndCheckoutTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
            'app.timezone' => 'America/Bogota',
            'payments.driver' => 'none',
        ]);
        DB::purge('sqlite');

        Schema::create('roles', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nombre');
        });
        DB::table('roles')->insert(['id' => 1, 'nombre' => 'Administrador']);
        DB::table('roles')->insert(['id' => 2, 'nombre' => 'Cliente']);

        Schema::create('usuarios', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nombre_usuario')->nullable();
            $table->string('nombres')->nullable();
            $table->string('apellidos')->nullable();
            $table->string('correo')->nullable();
            $table->string('password_hash')->nullable();
            $table->unsignedInteger('rol_id')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamp('creado_en')->nullable();
            $table->timestamp('actualizado_en')->nullable();
        });

        Schema::create('pedidos', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('usuario_id');
            $table->string('estado')->default('PENDIENTE');
            $table->string('direccion_entrega')->nullable();
            $table->decimal('total', 14, 2)->default(0);
            $table->timestamp('creado_en')->nullable();
            $table->timestamp('actualizado_en')->nullable();
        });

        Schema::create('productos', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nombre');
            $table->string('imagen')->nullable();
            $table->decimal('precio_venta', 12, 2);
            $table->decimal('stock_actual', 14, 3);
            $table->boolean('disponible')->default(true);
            $table->boolean('activo')->default(true);
            $table->timestamp('creado_en')->nullable();
            $table->timestamp('actualizado_en')->nullable();
        });

        Schema::create('carrito_items', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('usuario_id');
            $table->unsignedInteger('producto_id');
            $table->unsignedInteger('cantidad');
            $table->timestamp('creado_en')->nullable();
            $table->timestamp('actualizado_en')->nullable();
        });

        Schema::create('detalle_pedidos', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('pedido_id');
            $table->unsignedInteger('producto_id');
            $table->unsignedInteger('cantidad');
            $table->decimal('precio_unitario', 12, 2);
        });

        Schema::create('movimientos_inventario', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('producto_id');
            $table->string('tipo');
            $table->string('motivo');
            $table->decimal('cantidad', 14, 3);
            $table->unsignedInteger('usuario_id');
            $table->string('observaciones')->nullable();
        });

        DB::unprepared("CREATE TRIGGER test_inventory_update AFTER INSERT ON movimientos_inventario
            BEGIN UPDATE productos SET stock_actual = stock_actual + CASE WHEN NEW.tipo = 'ENTRADA'
            THEN NEW.cantidad ELSE -NEW.cantidad END WHERE id = NEW.producto_id; END");

        $reservations = require base_path('database/migrations/features/2026_12_18_000001_create_reservation_tables.php');
        $reservations->up();
        $checkout = require base_path('database/migrations/features/2026_12_18_000002_create_customer_addresses_and_payments.php');
        $checkout->up();
        $paymentEvents = require base_path('database/migrations/features/2026_12_18_000003_add_provider_event_id_to_order_payments.php');
        $paymentEvents->up();
        $paymentEventHistory = require base_path('database/migrations/features/2026_12_18_000004_create_payment_provider_events.php');
        $paymentEventHistory->up();
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_reservation_slots_exclude_overlapping_duration(): void
    {
        Carbon::setTestNow(Carbon::parse('2030-01-02 06:00:00', 'America/Bogota'));
        $user = $this->createUser();
        $table = Mesa::query()->create(['nombre' => 'Mesa 1', 'capacidad' => 4, 'activa' => true]);
        Reservacion::query()->create([
            'usuario_id' => $user->id,
            'mesa_id' => $table->id,
            'fecha' => '2030-01-02',
            'hora' => '07:30',
            'duracion_minutos' => 60,
            'personas' => 2,
            'estado' => Reservacion::STATE_CONFIRMED,
        ]);

        $slots = app(ReservationAvailabilityService::class)->slots('2030-01-02', 2);
        $byTime = collect($slots)->keyBy('time');

        $this->assertFalse($byTime['07:30']['available']);
        $this->assertFalse($byTime['08:00']['available']);
        $this->assertTrue($byTime['08:30']['available']);
        $this->assertTrue($byTime['19:00']['available']);
        $this->assertArrayNotHasKey('19:30', $byTime);
    }

    public function test_authenticated_client_can_render_reservations_page_without_configured_tables(): void
    {
        $this->actingAs($this->createUser())
            ->get('/reservaciones')
            ->assertOk()
            ->assertSee('Reservaciones')
            ->assertSee('Mesas en preparación');
    }

    public function test_authenticated_client_can_render_reservation_details_and_notes(): void
    {
        Carbon::setTestNow(Carbon::parse('2030-01-02 06:00:00', 'America/Bogota'));
        $user = $this->createUser();
        $table = Mesa::query()->create(['nombre' => 'Mesa 1', 'capacidad' => 4, 'activa' => true]);
        Reservacion::query()->create([
            'usuario_id' => $user->id,
            'mesa_id' => $table->id,
            'fecha' => '2030-01-03',
            'hora' => '10:00:00',
            'duracion_minutos' => 60,
            'personas' => 2,
            'notas' => 'Cumpleaños',
            'estado' => Reservacion::STATE_PENDING,
        ]);

        $this->actingAs($user)
            ->get('/reservaciones')
            ->assertOk()
            ->assertSee('Mesa 1')
            ->assertSee('Cumpleaños');
    }

    public function test_client_booking_persists_with_a_compatible_available_table(): void
    {
        Carbon::setTestNow(Carbon::parse('2030-01-02 06:00:00', 'America/Bogota'));
        $user = $this->createUser();
        $table = Mesa::query()->create(['nombre' => 'Mesa 1', 'capacidad' => 4, 'activa' => true]);

        $this->actingAs($user)
            ->post('/reservaciones', [
                'fecha' => '2030-01-02',
                'hora' => '07:30',
                'personas' => 3,
                'notas' => 'Cumpleaños',
            ])
            ->assertRedirect(route('reservations.index'));

        $this->assertDatabaseHas('reservaciones', [
            'usuario_id' => $user->id,
            'mesa_id' => $table->id,
            'fecha' => '2030-01-02',
            'hora' => '07:30',
            'personas' => 3,
            'estado' => Reservacion::STATE_PENDING,
            'notas' => 'Cumpleaños',
        ]);
    }

    public function test_client_booking_rejects_an_occupied_slot_on_the_server(): void
    {
        Carbon::setTestNow(Carbon::parse('2030-01-02 06:00:00', 'America/Bogota'));
        $user = $this->createUser();
        $table = Mesa::query()->create(['nombre' => 'Mesa 1', 'capacidad' => 4, 'activa' => true]);
        Reservacion::query()->create([
            'usuario_id' => $user->id,
            'mesa_id' => $table->id,
            'fecha' => '2030-01-02',
            'hora' => '07:30:00',
            'duracion_minutos' => 60,
            'personas' => 2,
            'estado' => Reservacion::STATE_CONFIRMED,
        ]);

        $this->actingAs($user)
            ->from('/reservaciones')
            ->post('/reservaciones', [
                'fecha' => '2030-01-02',
                'hora' => '07:30',
                'personas' => 2,
            ])
            ->assertRedirect('/reservaciones')
            ->assertSessionHasErrors('hora');

        $this->assertSame(1, Reservacion::query()->count());
    }

    public function test_client_can_cancel_own_upcoming_reservation(): void
    {
        Carbon::setTestNow(Carbon::parse('2030-01-02 06:00:00', 'America/Bogota'));
        $user = $this->createUser();
        $table = Mesa::query()->create(['nombre' => 'Mesa 1', 'capacidad' => 4, 'activa' => true]);
        $reservation = Reservacion::query()->create([
            'usuario_id' => $user->id,
            'mesa_id' => $table->id,
            'fecha' => '2030-01-02',
            'hora' => '07:30',
            'duracion_minutos' => 60,
            'personas' => 2,
            'estado' => Reservacion::STATE_PENDING,
        ]);

        $this->actingAs($user)
            ->patch('/reservaciones/'.$reservation->id)
            ->assertSessionHas('ok');

        $this->assertDatabaseHas('reservaciones', [
            'id' => $reservation->id,
            'estado' => Reservacion::STATE_CANCELLED,
        ]);
    }

    public function test_admin_can_confirm_a_valid_reservation(): void
    {
        Carbon::setTestNow(Carbon::parse('2030-01-02 06:00:00', 'America/Bogota'));
        $client = $this->createUser();
        $adminId = DB::table('usuarios')->insertGetId([
            'nombre_usuario' => 'admin-test',
            'nombres' => 'Admin',
            'apellidos' => 'Prueba',
            'correo' => 'admin@example.test',
            'password_hash' => 'not-used',
            'rol_id' => 1,
            'activo' => true,
        ]);
        $admin = User::query()->findOrFail($adminId);
        $table = Mesa::query()->create(['nombre' => 'Mesa 1', 'capacidad' => 4, 'activa' => true]);
        $reservation = Reservacion::query()->create([
            'usuario_id' => $client->id,
            'mesa_id' => $table->id,
            'fecha' => '2030-01-03',
            'hora' => '10:00',
            'duracion_minutos' => 60,
            'personas' => 2,
            'estado' => Reservacion::STATE_PENDING,
        ]);

        $this->actingAs($admin)
            ->patch('/admin/reservaciones/'.$reservation->id, [
                'mesa_id' => $table->id,
                'estado' => Reservacion::STATE_CONFIRMED,
            ])
            ->assertSessionHas('ok');

        $this->assertDatabaseHas('reservaciones', [
            'id' => $reservation->id,
            'estado' => Reservacion::STATE_CONFIRMED,
        ]);
    }

    public function test_checkout_records_pending_order_and_decrements_stock_once(): void
    {
        $user = $this->createUser();
        $product = $this->createProduct(stock: 5);
        Carrito::query()->create(['usuario_id' => $user->id, 'producto_id' => $product->id, 'cantidad' => 2]);

        $key = (string) str()->uuid();
        $service = app(OrderCheckoutService::class);
        $orderId = $service->placeOrder($user, $key, 'cash_on_delivery', null, 'Calle 1, Bogotá');
        $replayedOrderId = $service->placeOrder($user, $key, 'cash_on_delivery', null, 'Calle 1, Bogotá');

        $this->assertSame($orderId, $replayedOrderId);
        $this->assertSame('PENDIENTE', DB::table('pedidos')->where('id', $orderId)->value('estado'));
        $this->assertSame('PENDIENTE', DB::table('pagos_pedido')->where('pedido_id', $orderId)->value('estado'));
        $this->assertSame(30.0, (float) DB::table('pedidos')->where('id', $orderId)->value('total'));
        $this->assertSame(1, DB::table('detalle_pedidos')->where('pedido_id', $orderId)->count());
        $this->assertSame(1, DB::table('movimientos_inventario')->where('producto_id', $product->id)->count());
        $this->assertSame(3.0, (float) DB::table('productos')->where('id', $product->id)->value('stock_actual'));
        $this->assertSame(0, DB::table('carrito_items')->where('usuario_id', $user->id)->count());
    }

    public function test_checkout_rejects_an_address_owned_by_another_user(): void
    {
        $owner = $this->createUser();
        $otherUser = $this->createUser();
        $product = $this->createProduct();
        Carrito::query()->create(['usuario_id' => $owner->id, 'producto_id' => $product->id, 'cantidad' => 1]);
        $address = CustomerAddress::query()->create([
            'usuario_id' => $otherUser->id,
            'alias' => 'Casa',
            'ciudad' => 'Bogotá',
            'direccion' => 'Calle 2',
            'principal' => true,
        ]);

        try {
            app(OrderCheckoutService::class)->placeOrder($owner, (string) str()->uuid(), 'cash_on_delivery', $address->id, null);
            $this->fail("A user must not be able to use another user's address.");
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('direccion_id', $exception->errors());
        }

        $this->assertSame(0, DB::table('pedidos')->count());
    }

    public function test_insufficient_stock_rolls_back_order_and_keeps_cart(): void
    {
        $user = $this->createUser();
        $product = $this->createProduct(stock: 1);
        Carrito::query()->create(['usuario_id' => $user->id, 'producto_id' => $product->id, 'cantidad' => 2]);

        try {
            app(OrderCheckoutService::class)->placeOrder($user, (string) str()->uuid(), 'cash_on_delivery', null, 'Calle 3');
            $this->fail('Insufficient stock must stop checkout.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('carrito', $exception->errors());
        }

        $this->assertSame(0, DB::table('pedidos')->count());
        $this->assertSame(1, DB::table('carrito_items')->where('usuario_id', $user->id)->count());
        $this->assertSame(1.0, (float) DB::table('productos')->where('id', $product->id)->value('stock_actual'));
    }

    public function test_cancelling_a_pending_order_restores_stock_only_once(): void
    {
        $user = $this->createUser();
        $product = $this->createProduct(stock: 4);
        $orderId = DB::table('pedidos')->insertGetId([
            'usuario_id' => $user->id,
            'estado' => 'PENDIENTE',
            'direccion_entrega' => 'Calle 4',
            'total' => '15.00',
        ]);
        DB::table('detalle_pedidos')->insert([
            'pedido_id' => $orderId,
            'producto_id' => $product->id,
            'cantidad' => 1,
            'precio_unitario' => '15.00',
        ]);
        DB::table('pagos_pedido')->insert([
            'pedido_id' => $orderId,
            'clave_idempotencia' => (string) str()->uuid(),
            'metodo' => 'cash_on_delivery',
            'estado' => 'PENDIENTE',
            'monto' => '15.00',
            'moneda' => 'COP',
        ]);

        $service = app(OrderStatusService::class);
        $service->update($orderId, 'CANCELADO', $user->id);
        $service->update($orderId, 'CANCELADO', $user->id);

        $this->assertSame('CANCELADO', DB::table('pedidos')->where('id', $orderId)->value('estado'));
        $this->assertSame('CANCELADO', DB::table('pagos_pedido')->where('pedido_id', $orderId)->value('estado'));
        $this->assertSame(5.0, (float) DB::table('productos')->where('id', $product->id)->value('stock_actual'));
        $this->assertSame(1, DB::table('movimientos_inventario')->where('producto_id', $product->id)->count());
    }

    public function test_admin_cannot_cancel_an_order_with_an_approved_payment(): void
    {
        $user = $this->createUser();
        $orderId = DB::table('pedidos')->insertGetId([
            'usuario_id' => $user->id,
            'estado' => 'PENDIENTE',
            'direccion_entrega' => 'Calle 5',
            'total' => '15.00',
        ]);
        DB::table('pagos_pedido')->insert([
            'pedido_id' => $orderId,
            'clave_idempotencia' => (string) str()->uuid(),
            'metodo' => 'card',
            'estado' => 'APROBADO',
            'monto' => '15.00',
            'moneda' => 'COP',
        ]);

        try {
            app(OrderStatusService::class)->update($orderId, 'CANCELADO', $user->id);
            $this->fail('An approved payment requires a refund before order cancellation.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('estado', $exception->errors());
        }

        $this->assertSame('PENDIENTE', DB::table('pedidos')->where('id', $orderId)->value('estado'));
        $this->assertSame(0, DB::table('movimientos_inventario')->count());
    }

    public function test_payment_gateway_stays_unavailable_without_provider_configuration(): void
    {
        config(['payments.driver' => 'none']);

        $this->assertFalse(app(PaymentGatewayManager::class)->isConfigured());
        $this->postJson('/api/webhooks/payments/wompi')->assertServiceUnavailable();
    }

    public function test_verified_webhook_events_are_idempotent_even_after_newer_events(): void
    {
        $user = $this->createUser();
        $orderId = DB::table('pedidos')->insertGetId([
            'usuario_id' => $user->id,
            'estado' => 'PENDIENTE',
            'direccion_entrega' => 'Calle 6',
            'total' => '15.00',
        ]);
        DB::table('pagos_pedido')->insert([
            'pedido_id' => $orderId,
            'proveedor' => 'wompi',
            'referencia_proveedor' => 'transaction-123',
            'clave_idempotencia' => 'a73f6103-1191-4512-822f-06c66b62002c',
            'metodo' => 'card',
            'estado' => 'PENDIENTE',
            'monto' => '15.00',
            'moneda' => 'COP',
        ]);
        $paymentId = (int) DB::table('pagos_pedido')->where('pedido_id', $orderId)->value('id');

        $pending = new VerifiedPayment('transaction-123', PaymentStatus::Processing, 1500, 'COP', 'a73f6103-1191-4512-822f-06c66b62002c', 'event-pending');
        $approved = new VerifiedPayment('transaction-123', PaymentStatus::Approved, 1500, 'COP', 'a73f6103-1191-4512-822f-06c66b62002c', 'event-approved');
        $gateway = \Mockery::mock(PaymentGateway::class);
        $gateway->shouldReceive('verifyWebhook')->times(3)->andReturn($pending, $approved, $pending);
        $manager = \Mockery::mock(PaymentGatewayManager::class);
        $manager->shouldReceive('isConfigured')->times(3)->andReturn(true, true, true);
        $manager->shouldReceive('provider')->times(3)->andReturn('wompi');
        $manager->shouldReceive('gateway')->times(3)->andReturn($gateway);
        $this->app->instance(PaymentGatewayManager::class, $manager);

        $payload = ['event' => 'ignored-by-verified-adapter'];
        $this->postJson('/api/webhooks/payments/wompi', $payload)->assertOk();
        $this->postJson('/api/webhooks/payments/wompi', $payload)->assertOk();
        $this->postJson('/api/webhooks/payments/wompi', $payload)->assertOk();

        $this->assertSame('APROBADO', DB::table('pagos_pedido')->where('id', $paymentId)->value('estado'));
        $this->assertSame(2, DB::table('eventos_pago_proveedor')->where('pago_pedido_id', $paymentId)->count());
    }

    public function test_cart_requires_authentication(): void
    {
        $this->get('/carrito')->assertRedirect(route('login'));
    }

    private function createUser(): User
    {
        $id = DB::table('usuarios')->insertGetId([
            'nombre_usuario' => 'client-'.$this->app->make('db')->table('usuarios')->count(),
            'nombres' => 'Cliente',
            'apellidos' => 'Prueba',
            'correo' => 'client'.$this->app->make('db')->table('usuarios')->count().'@example.test',
            'password_hash' => 'not-used',
            'rol_id' => 2,
            'activo' => true,
        ]);

        return User::query()->findOrFail($id);
    }

    private function createProduct(string $stock = '10'): Product
    {
        return Product::query()->create([
            'nombre' => 'Pan de prueba',
            'precio_venta' => '15.00',
            'stock_actual' => $stock,
            'disponible' => true,
            'activo' => true,
        ]);
    }
}
