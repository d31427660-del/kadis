@extends('layouts.admin')

@section('title', 'KADIS — Пользователи')
@section('page_title', 'Пользователи')

@section('content')
<div class="admin-filter-bar">
  <form method="GET" class="admin-filter-form">
    <input type="text" name="search" class="form-control" placeholder="Поиск пользователя (имя, email, телефон)..." value="{{ $search }}" style="max-width:340px;">
    <button type="submit" class="btn btn-primary">Найти</button>
    @if ($search)
      <a href="{{ route('admin.users.index') }}" class="btn">Сбросить</a>
    @endif
  </form>
</div>

<div class="card">
  <div class="card-title">Список зарегистрированных пользователей и статистика их активности</div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Имя</th>
          <th>Контакты</th>
          <th>Клуб KADIS</th>
          <th>Регистрация</th>
          <th>Заказов</th>
          <th>Сумма покупок</th>
          <th style="text-align:right;">Действия</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($users as $u)
        <tr>
          <td>{{ $u->id }}</td>
          <td>
            <div style="display:flex; align-items:center; gap:8px;">
              <div style="width:32px; height:32px; background:var(--gold); color:#fff; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:600; font-size:12px;">
                {{ mb_substr($u->name, 0, 1) }}
              </div>
              <div class="td-name" style="font-weight:600;">{{ $u->name }}</div>
            </div>
          </td>
          <td>
            <div style="font-size:.82rem; color:var(--dark);">{{ $u->email }}</div>
            @if($u->phone)
              <div style="font-size:.7rem; color:#7A5A62; margin-top:2px;">📞 {{ $u->phone }}</div>
            @endif
          </td>
          <td>
            <span class="badge" style="background:#FFF3CD; color:#856404; font-weight:600; text-transform:uppercase; font-size:9px;">
              KADIS CLUB
            </span>
            <span style="font-size:11px; color:var(--mid); margin-left:4px;">({{ $u->loyalty_points }} б.)</span>
          </td>
          <td style="font-size:.8rem; color:var(--mid);">
            {{ $u->created_at ? $u->created_at->format('d.m.Y') : '—' }}
          </td>
          <td style="font-weight:700; text-align:center;">
            @if($u->orders_count > 0)
              <span class="badge" style="background:var(--burgundy); color:#fff; font-size:11px; padding:3px 8px; border-radius:10px;">
                {{ $u->orders_count }}
              </span>
            @else
              <span style="color:#aaa; font-weight:normal;">0</span>
            @endif
          </td>
          <td class="td-price" style="font-weight:700; color:var(--dark);">
            {{ number_format($u->orders_sum_total ?? 0, 2, ',', ' ') }} р.
          </td>
          <td style="text-align:right; white-space:nowrap;">
            <a href="{{ route('admin.users.show', $u->id) }}" class="btn btn-secondary btn-sm">Профиль</a>
            <form method="POST" action="{{ route('admin.users.delete', $u->id) }}" style="display:inline;" onsubmit="return confirm('Удалить пользователя {{ $u->email }}? (При наличии заказов аккаунт будет заблокирован)')">
              @csrf
              <button type="submit" class="btn btn-danger btn-sm">Удалить</button>
            </form>
          </td>
        </tr>
        @endforeach
        @if ($users->isEmpty())
          <tr><td colspan="8" style="text-align:center; padding:2rem; color:#7a5a62;">Пользователей не найдено</td></tr>
        @endif
      </tbody>
    </table>
  </div>
  
  @if ($users->hasPages())
    <div style="margin-top:1.5rem; display:flex; justify-content:center; align-items:center; gap:10px;">
      {{-- Previous Page Link --}}
      @if ($users->onFirstPage())
        <span style="padding:8px 16px; background:#f4f4f4; color:#aaa; border-radius:4px; border:1px solid #ddd; cursor:not-allowed; font-size:12px; font-weight:600;">« Назад</span>
      @else
        <a href="{{ $users->previousPageUrl() }}" style="padding:8px 16px; background:#fff; color:var(--dark); border-radius:4px; border:1px solid var(--border); text-decoration:none; font-size:12px; font-weight:600; transition:all 0.2s;" onmouseover="this.style.background='var(--gold)'; this.style.color='#fff';" onmouseout="this.style.background='#fff'; this.style.color='var(--dark)';">« Назад</a>
      @endif

      {{-- Page Info --}}
      <span style="font-size:13px; color:var(--mid); font-family:var(--font);">
        Страница {{ $users->currentPage() }} из {{ $users->lastPage() }}
      </span>

      {{-- Next Page Link --}}
      @if ($users->hasMorePages())
        <a href="{{ $users->nextPageUrl() }}" style="padding:8px 16px; background:#fff; color:var(--dark); border-radius:4px; border:1px solid var(--border); text-decoration:none; font-size:12px; font-weight:600; transition:all 0.2s;" onmouseover="this.style.background='var(--gold)'; this.style.color='#fff';" onmouseout="this.style.background='#fff'; this.style.color='var(--dark)';">Вперед »</a>
      @else
        <span style="padding:8px 16px; background:#f4f4f4; color:#aaa; border-radius:4px; border:1px solid #ddd; cursor:not-allowed; font-size:12px; font-weight:600;">Вперед »</span>
      @endif
    </div>
  @endif
</div>
@endsection
