<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Editar producto</title>
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body>
<div class="container narrow">
<h1>Editar producto #{{ $product->product_id }}</h1>
<p class="toolbar"><a class="btn btn-outline btn-sm" href="{{ route('products.index') }}">&larr; Volver al listado</a></p>
<form action="{{ route('products.update', $product) }}" method="POST">
  @csrf
  @method('PUT')
  <div class="form-group">
    <label for="name">Nombre:</label>
    <input id="name" name="name" value="{{ old('name', $product->name) }}" required>
    @error('name') <p class="error">{{ $message }}</p> @enderror
  </div>
  <div class="form-group">
    <label for="category_id">Categoría:</label>
    <select id="category_id" name="category_id" required>
      <option value="">Seleccione...</option>
      @foreach ($categories as $category)
        <option value="{{ $category->category_id }}" @selected(old('category_id', $product->category_id) == $category->category_id)>{{ $category->name }}</option>
      @endforeach
    </select>
    @error('category_id') <p class="error">{{ $message }}</p> @enderror
  </div>
  <div class="form-group">
    <label for="description">Descripción:</label>
    <textarea id="description" name="description">{{ old('description', $product->description) }}</textarea>
    @error('description') <p class="error">{{ $message }}</p> @enderror
  </div>
  <div class="form-group">
    <label for="price">Precio:</label>
    <input type="number" id="price" name="price" min="0" step="0.01" value="{{ old('price', $product->price) }}" required>
    @error('price') <p class="error">{{ $message }}</p> @enderror
  </div>
  <div class="form-group">
    <label for="stock">Stock:</label>
    <input type="number" id="stock" name="stock" min="0" step="1" value="{{ old('stock', $product->stock) }}" required>
    @error('stock') <p class="error">{{ $message }}</p> @enderror
  </div>
  <div class="form-actions">
    <button type="submit" class="btn">Actualizar producto</button>
    <a class="btn btn-outline" href="{{ route('products.index') }}">Cancelar</a>
  </div>
</form>
</div>
</body>
</html>