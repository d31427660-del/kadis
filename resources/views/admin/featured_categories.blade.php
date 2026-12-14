@extends('layouts.admin')

@section('title', 'KADIS — Найдите свой уход')
@section('page_title', 'Блоки «Найдите свой уход» на главной')

@section('content')
<div style="margin-bottom: 2rem; background: #fff; border: 1px solid var(--border); padding: 1.5rem; font-family: var(--font); color: var(--mid); line-height: 1.5;">
    💡 <strong>Как это работает:</strong><br>
    На главной странице в секции <strong>«Найдите свой уход»</strong> отображаются выбранные вами категории (<strong>максимум 3</strong>).<br>
    Вы можете напрямую включать или отключать их показ с помощью галочки <em>«Отображать на главной»</em> ниже. Если вы попытаетесь выбрать 4-ю категорию, система попросит сначала отключить одну из ранее выбранных.
</div>

@if ($errors->any())
  <div style="background:#F8D7DA; color:#721C24; border:1px solid #F5C6CB; padding:1rem; border-radius:4px; margin-bottom:1.5rem; font-family:var(--font);">
    <ul style="margin:0; padding-left:20px; font-size:13px;">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(360px, 1fr)); gap:20px; align-items: start; margin-bottom: 2rem;">
  @foreach ($categories as $cat)
    <div class="card" style="margin-bottom: 0; padding: 20px; display: flex; flex-direction: column; gap: 15px; border-top: 4px solid {{ $cat->is_featured ? 'var(--gold)' : '#ccc' }};">
      <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:5px;">
        <h3 style="font-family:var(--font-s); font-size:18px; color:var(--dark); margin:0;">{{ $cat->name }}</h3>
        <div style="display:flex; gap:5px;">
          <span class="badge" style="background:{{ $cat->is_featured ? '#FFF3CD' : '#f4f4f4' }}; color:{{ $cat->is_featured ? '#856404' : '#666' }}; font-weight:600;">
            {{ $cat->is_featured ? 'На главной' : 'Не на главной' }}
          </span>
          <span class="badge" style="background:{{ $cat->is_active ? '#D4EDDA' : '#F8D7DA' }}; color:{{ $cat->is_active ? '#155724' : '#721C24' }}">
            {{ $cat->is_active ? 'Активна' : 'Скрыта' }}
          </span>
        </div>
      </div>

      <form method="POST" action="{{ route('admin.featured-categories.update', $cat->id) }}" enctype="multipart/form-data" style="display:flex; flex-direction:column; gap:12px;">
        @csrf
        
        <!-- Category Image Preview and Upload -->
        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label" style="font-size:9px;">Изображение для главной</label>
          <div style="display:flex; gap:12px; align-items:center;">
            @if ($cat->image)
              <img src="{{ $cat->image }}" onerror="this.style.display='none'" style="width:70px; height:70px; object-fit:cover; border-radius:4px; border:1px solid var(--border); flex-shrink:0;">
            @else
              <div style="width:70px; height:70px; background:#faf9f6; border-radius:4px; border:1px dashed var(--gold); display:flex; align-items:center; justify-content:center; color:var(--gold); font-size:16px;">✦</div>
            @endif
            <div style="flex-grow:1;">
              <input type="file" name="image" class="form-control" accept="image/*" style="font-size:10px; padding:6px 10px;">
              <span style="font-size:9px; color:var(--light);">Рекомендуется: вертикальное фото</span>
            </div>
          </div>
        </div>



        <!-- Tag/Badge text (stored in homepage_tag) -->
        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label" style="font-size:9px;">Текст на плашке (тег, до 80 символов)</label>
          <input type="text" name="homepage_tag" maxlength="80" class="form-control" value="{{ $cat->homepage_tag }}" placeholder="Например: Новинка сезона, Для тела, Декор" style="padding: 8px 10px;">
        </div>

        <!-- Active Checkbox -->
        <div class="form-group" style="margin-bottom: 0; display:flex; align-items:center; gap:8px;">
          <input type="checkbox" name="is_featured" id="featured-{{ $cat->id }}" value="1" @if($cat->is_featured) checked @endif style="accent-color:var(--gold); width:14px; height:14px; cursor:pointer;">
          <label for="featured-{{ $cat->id }}" style="font-size:11px; cursor:pointer; font-weight:500;">Отображать на главной странице</label>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-primary" style="margin-top:8px; width:100%; padding: 8px 0; font-size:10px; font-weight:600; letter-spacing:1px;">
          Сохранить изменения
        </button>
      </form>
    </div>
  @endforeach
</div>
@endsection
