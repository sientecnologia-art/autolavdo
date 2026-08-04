<div class="mb-3">
    <label>Nombre</label>
    <input type="text" name="nombre" class="form-control" 
           value="{{ old('nombre', $lavador->nombre ?? '') }}" required>
</div>

<div class="mb-3">
    <label>Apellido Paterno</label>
    <input type="text" name="apellido_paterno" class="form-control" 
           value="{{ old('apellido_paterno', $lavador->apellido_paterno ?? '') }}" required>
</div>

<div class="mb-3">
    <label>Apellido Materno</label>
    <input type="text" name="apellido_materno" class="form-control" 
           value="{{ old('apellido_materno', $lavador->apellido_materno ?? '') }}">
</div>

<div class="mb-3">
    <label>Celular</label>
    <input type="text" name="celular" class="form-control" 
           value="{{ old('celular', $lavador->celular ?? '') }}" required>
</div>

<div class="mb-3">
    <label>Correo electrónico</label>
    <input type="email" name="mail" class="form-control" 
           value="{{ old('mail', $lavador->mail ?? '') }}" required>
</div>

<div class="mb-3">
    <label>Dirección</label>
    <textarea name="direccion" class="form-control">{{ old('direccion', $lavador->direccion ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label>INE Anverso</label>
    <input type="file" name="ine_anverso" class="form-control">
    @if(!empty($lavador->ine_anverso))
        <p class="mt-2">Archivo actual: 
            <a href="{{ asset('storage/'.$lavador->ine_anverso) }}" target="_blank">Ver Anverso</a>
        </p>
    @endif
</div>

<div class="mb-3">
    <label>INE Reverso</label>
    <input type="file" name="ine_reverso" class="form-control">
    @if(!empty($lavador->ine_reverso))
        <p class="mt-2">Archivo actual: 
            <a href="{{ asset('storage/'.$lavador->ine_reverso) }}" target="_blank">Ver Reverso</a>
        </p>
    @endif
</div>
