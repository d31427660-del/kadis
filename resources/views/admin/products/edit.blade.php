@extends('layouts.admin')

@section('title', 'KADIS — Редактировать товар')
@section('page_title', 'Редактировать товар')

@section('content')
<div class="card">
  <form method="POST" action="{{ route('admin.products.update', $product->id) }}" enctype="multipart/form-data">
    @csrf

    <div class="form-group" style="margin-bottom:1.5rem;">
      <label class="form-label">Изображение товара</label>
      @if ($product->image)
        <div style="margin-bottom:0.8rem;">
          <img src="{{ $product->image }}" alt="Текущее изображение" style="max-height:100px; border-radius:4px; border:1.5px solid rgba(168,130,62,0.2);">
        </div>
      @endif
      <input type="file" name="image" class="form-control" accept="image/*">
    </div>

    <div class="form-grid">
      <div class="form-group">
        <label class="form-label">Название товара *</label>
        <input type="text" name="name" class="form-control" placeholder="Например: Очищающая энзимная пудра" value="{{ old('name', $product->name) }}" required>
      </div>
      <div class="form-group">
        <label class="form-label">Артикул (SKU)</label>
        <input type="text" name="sku" class="form-control" placeholder="Например: KAD-001" value="{{ old('sku', $product->sku) }}">
      </div>
    </div>

    <div class="form-grid">
      <div class="form-group">
        <label class="form-label">Бренд</label>
        <input type="text" name="brand" class="form-control" placeholder="Например: KADIS" value="{{ old('brand', $product->brand) }}">
      </div>
      <div class="form-group">
        <label class="form-label">Категория *</label>
        <select name="category_id" class="form-control" required>
          <option value="">Выберите категорию</option>
          @foreach ($categories as $cat)
            <option value="{{ $cat->id }}" @if(old('category_id', $product->category_id) == $cat->id) selected @endif>{{ $cat->parent ? $cat->parent->name . ' / ' : '' }}{{ $cat->name }}</option>
          @endforeach
        </select>
      </div>
    </div>

    <div class="form-grid">
      <div class="form-group">
        <label class="form-label">Цена (BYN) *</label>
        <input type="number" name="price" class="form-control" placeholder="0.00" step="0.01" min="0" value="{{ old('price', $product->price) }}" required>
      </div>
      <div class="form-group">
        <label class="form-label">Старая цена (BYN, строго больше текущей)</label>
        <input type="number" name="price_old" class="form-control" placeholder="0.00" step="0.01" min="0" value="{{ old('price_old', $product->price_old) }}">
      </div>
    </div>

    <div class="form-grid" style="grid-template-columns: repeat(3, 1fr);">
      <div class="form-group">
        <label class="form-label">Количество на складе *</label>
        <input type="number" name="stock" class="form-control" min="0" value="{{ old('stock', $product->stock) }}" required>
      </div>
      <div class="form-group">
        <label class="form-label">Объём (мл)</label>
        <input type="number" name="volume_ml" class="form-control" min="0" placeholder="Например: 150" value="{{ old('volume_ml', $product->volume_ml) }}">
      </div>
      <div class="form-group">
        <label class="form-label">Вес (г)</label>
        <input type="number" name="weight_g" class="form-control" min="0" placeholder="Например: 200" value="{{ old('weight_g', $product->weight_g) }}">
      </div>
    </div>

    <div class="form-grid">
      <div class="form-group">
        <label class="form-label">Бейдж (акция, хит, new)</label>
        <input type="text" name="badge" class="form-control" placeholder="Например: NEW, SALE, -10%" value="{{ old('badge', $product->badge) }}">
      </div>
      <div class="form-group" style="display:flex; gap:1.5rem; align-items:center; margin-top:28px;">
        <label style="display:flex; align-items:center; gap:.5rem; cursor:pointer;">
          <input type="checkbox" name="is_active" value="1" @if($product->is_active) checked @endif style="accent-color:var(--gold);">
          <span>Активен (виден на сайте)</span>
        </label>
        <label style="display:flex; align-items:center; gap:.5rem; cursor:pointer;">
          <input type="checkbox" name="is_featured" value="1" @if($product->is_featured) checked @endif style="accent-color:var(--gold);">
          <span>Показывать на главной</span>
        </label>
      </div>
    </div>

    <div class="form-group">
      <label class="form-label">Описание товара</label>
      <textarea name="description" class="form-control" rows="4" placeholder="Введите подробное описание товара">{{ old('description', $product->description) }}</textarea>
    </div>

    <div class="form-group">
      <label class="form-label">Ингредиенты (Состав)</label>
      <textarea name="ingredients" class="form-control" rows="3" placeholder="Например: Aqua, Glycerin, Sodium Hyaluronate...">{{ old('ingredients', $product->ingredients) }}</textarea>
    </div>

    <div style="margin-top:2rem; display:flex; gap:1rem;">
      <button type="submit" class="btn btn-primary">Сохранить изменения</button>
      <a href="{{ route('admin.products.index') }}" class="btn">Отмена</a>
    </div>
  </form>
</div>
@endsection
