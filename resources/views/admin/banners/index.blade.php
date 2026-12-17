@extends('layouts.admin')

@section('title', 'KADIS — Баннеры на главной')
@section('page_title', 'Баннеры на главной')

@section('content')
<div class="admin-split-grid">
  <!-- Create Banner Form -->
  <div class="card">
    <div class="card-title">Добавить слайд</div>
    <form method="POST" action="{{ route('admin.banners.store') }}" enctype="multipart/form-data">
      @csrf
      <div class="form-group">
        <label class="form-label">Заголовок *</label>
        <input type="text" name="title" class="form-control" placeholder="НОВАЯ КОЛЛЕКЦИЯ" value="{{ old('title') }}" required>
      </div>
      <div class="form-group">
        <label class="form-label">Подзаголовок</label>
        <textarea name="subtitle" class="form-control" rows="3" placeholder="Краткое описание предложения...">{{ old('subtitle') }}</textarea>
      </div>
      <div class="form-grid">
        <div class="form-group">
          <label class="form-label">Текст кнопки *</label>
          <input type="text" name="button_text" class="form-control" value="{{ old('button_text', 'Купить') }}" required>
        </div>
        <div class="form-group">
          <label class="form-label">Порядок *</label>
          <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', ($banners->max('sort_order') ?? 0) + 1) }}" min="0" required>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Ссылка кнопки *</label>
        <input type="text" name="button_url" class="form-control" value="{{ old('button_url', '#products') }}" placeholder="/catalog или #products" required>
      </div>
      <div class="form-group">
        <label class="form-label">Мелкая подпись под кнопкой</label>
        <input type="text" name="note" class="form-control" value="{{ old('note') }}" placeholder="Без парабенов и силиконов">
      </div>
      <div class="form-group">
        <label class="form-label">Изображение (JPG/PNG/WebP до 5 МБ) *</label>
        <input type="file" name="image" class="form-control" accept="image/*" required>
      </div>
      <div class="form-group">
        <label style="display:flex; align-items:center; gap:.5rem; cursor:pointer;">
          <input type="checkbox" name="is_active" value="1" checked style="accent-color:var(--gold);">
          <span>Показывать в слайдере</span>
        </label>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;">Добавить баннер</button>
    </form>
  </div>

  <!-- Banners List -->
  <div class="card">
    <div class="card-title">Слайды главной страницы ({{ $banners->count() }})</div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Превью</th>
            <th>Заголовок и кнопка</th>
            <th>Статус</th>
            <th>Действия</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($banners as $b)
          <tr>
            <td>{{ $b->sort_order }}</td>
            <td>
              <img src="{{ str_starts_with($b->image, '/') || str_starts_with($b->image, 'http') ? $b->image : asset($b->image) }}" alt="{{ $b->title }}" style="width:92px; height:52px; object-fit:cover; border-radius:4px; border:1px solid var(--border);">
            </td>
            <td>
              <div class="td-name">{{ $b->title }}</div>
              @if ($b->subtitle)
                <div style="font-size:11px; color:var(--mid); max-width:300px; margin:2px 0;">{{ Str::limit($b->subtitle, 80) }}</div>
              @endif
              <div style="font-size:10px; color:var(--gold);">[{{ $b->button_text }}] → {{ $b->button_url }}</div>
            </td>
            <td>
              <span class="badge" style="background:{{ $b->is_active ? '#D4EDDA' : '#F8D7DA' }}; color:{{ $b->is_active ? '#155724' : '#721C24' }}">
                {{ $b->is_active ? 'Активен' : 'Скрыт' }}
              </span>
            </td>
            <td>
              <div style="display:flex; gap:.4rem; flex-wrap:nowrap;">
                <a href="{{ route('admin.banners.edit', $b->id) }}" class="btn btn-sm">Ред.</a>
                <form method="POST" action="{{ route('admin.banners.toggle', $b->id) }}" style="display:inline;">
                  @csrf
                  <button type="submit" class="btn btn-sm">{{ $b->is_active ? 'Скрыть' : 'Показать' }}</button>
                </form>
                <form method="POST" action="{{ route('admin.banners.delete', $b->id) }}" style="display:inline;" onsubmit="return confirm('Удалить этот баннер?')">
                  @csrf
                  <button type="submit" class="btn btn-danger btn-sm">Удалить</button>
                </form>
              </div>
            </td>
          </tr>
          @empty
          <tr><td colspan="5" style="text-align:center; padding:2rem; color:var(--mid);">Баннеров пока нет</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
