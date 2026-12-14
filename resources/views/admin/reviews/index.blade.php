@extends('layouts.admin')

@section('title', 'KADIS — Отзывы')
@section('page_title', 'Отзывы')

@section('content')
<div class="admin-filter-bar">
  <form method="GET" class="admin-filter-form">
    <input type="text" name="search" class="form-control" placeholder="Поиск по автору, тексту, товару..." value="{{ $search ?? '' }}" style="max-width:280px;">
    <select name="status" class="form-control" style="width:170px;">
      <option value="">Все статусы</option>
      <option value="pending" @if(($status ?? '') === 'pending') selected @endif>На модерации</option>
      <option value="approved" @if(($status ?? '') === 'approved') selected @endif>Одобренные</option>
    </select>
    <select name="rating" class="form-control" style="width:140px;">
      <option value="">Все оценки</option>
      @for($st = 5; $st >= 1; $st--)
        <option value="{{ $st }}" @if((string)($rating ?? '') === (string)$st) selected @endif>{{ $st }} ★</option>
      @endfor
    </select>
    <button type="submit" class="btn btn-primary">Фильтр</button>
    @if(($search ?? '') || ($status ?? '') || ($rating ?? ''))
      <a href="{{ route('admin.reviews.index') }}" class="btn">Сбросить</a>
    @endif
  </form>
</div>

<div class="card">
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Покупатель</th>
          <th>Товар</th>
          <th>Оценка</th>
          <th>Текст отзыва</th>
          <th>Статус</th>
          <th>Дата</th>
          <th>Действия</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($reviews as $r)
        <tr>
          <td>
            <strong>{{ $r->author_name }}</strong>
            <div style="font-size:.7rem; color:#7A5A62;">{{ $r->author_city }}</div>
          </td>
          <td>
            @if ($r->product)
              <div style="font-size:.82rem; font-weight:500;">{{ $r->product->name }}</div>
              <div style="font-size:.7rem; color:#7A5A62;">{{ $r->product->brand }}</div>
            @else
              <span style="color:#7A5A62; font-style:italic;">Товар удален</span>
            @endif
          </td>
          <td style="color:var(--gold); font-size:1.1rem; white-space:nowrap;">
            {{ str_repeat('★', (int)$r->rating) }}{{ str_repeat('☆', 5 - (int)$r->rating) }}
          </td>
          <td style="max-width:300px; font-size:.82rem; line-height:1.4;">
            {{ $r->text }}
          </td>
          <td>
            <span class="badge" style="background:{{ $r->is_approved ? '#D4EDDA' : '#FFF3CD' }}; color:{{ $r->is_approved ? '#155724' : '#856404' }}">
              {{ $r->is_approved ? 'Одобрен' : 'На модерации' }}
            </span>
          </td>
          <td style="white-space:nowrap;">{{ $r->created_at ? $r->created_at->format('d.m.Y') : '' }}</td>
          <td>
            <div style="display:flex; gap:.4rem; white-space:nowrap;">
              @if (!$r->is_approved)
                <form method="POST" action="{{ route('admin.reviews.approve', $r->id) }}" style="display:inline;">
                  @csrf
                  <button type="submit" class="btn btn-primary btn-sm">Одобрить</button>
                </form>
              @else
                <form method="POST" action="{{ route('admin.reviews.unapprove', $r->id) }}" style="display:inline;">
                  @csrf
                  <button type="submit" class="btn btn-secondary btn-sm">Скрыть</button>
                </form>
              @endif
              <form method="POST" action="{{ route('admin.reviews.delete', $r->id) }}" style="display:inline;" onsubmit="return confirm('Вы уверены, что хотите удалить этот отзыв?')">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm">Удалить</button>
              </form>
            </div>
          </td>
        </tr>
        @endforeach
        @if ($reviews->isEmpty())
        <tr><td colspan="7" style="text-align:center; color:#7A5A62; padding:2rem;">Отзывов не найдено</td></tr>
        @endif
      </tbody>
    </table>
  </div>

  @if ($reviews->hasPages())
    <div style="margin-top:1.5rem; display:flex; justify-content:center; align-items:center; gap:10px;">
      @if ($reviews->onFirstPage())
        <span class="btn" style="opacity:.45; cursor:not-allowed;">« Назад</span>
      @else
        <a href="{{ $reviews->previousPageUrl() }}" class="btn">« Назад</a>
      @endif
      <span style="font-size:12px; color:var(--mid);">Страница {{ $reviews->currentPage() }} из {{ $reviews->lastPage() }}</span>
      @if ($reviews->hasMorePages())
        <a href="{{ $reviews->nextPageUrl() }}" class="btn">Вперёд »</a>
      @else
        <span class="btn" style="opacity:.45; cursor:not-allowed;">Вперёд »</span>
      @endif
    </div>
  @endif
</div>
@endsection
