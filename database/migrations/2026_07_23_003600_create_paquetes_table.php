public function up(): void
{
    Schema::create('paquetes', function (Blueprint $table) {
        $table->id();
        $table->string('nombre');
        $table->text('descripcion')->nullable();
        $table->decimal('precio', 8, 2);
        $table->enum('estatus', ['activo', 'inactivo'])->default('activo'); // nuevo campo
        $table->timestamps();
    });
}
