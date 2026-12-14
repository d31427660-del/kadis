@extends('layouts.admin')

@section('title', 'KADIS — Подписчики рассылки')
@section('page_title', 'Подписчики рассылки')

@section('content')
<div class="card">
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Email</th>
          <th>Активен</th>
          <th>Дата подписки</th>
          <th>Действия</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($subscribers as $sub)
        <tr>
          <td>{{ $sub->id }}</td>
          <td><strong>{{ $sub->email }}</strong></td>
          <td>
            <span class="badge" style="background:{{ $sub->is_active ? '#D4EDDA' : '#F8D7DA' }}; color:{{ $sub->is_active ? '#155724' : '#721C24' }}">
              {{ $sub->is_active ? 'Подписан' : 'Отписан' }}
            </span>
          </td>
          <td>{{ $sub->created_at ? $sub->created_at->format('d.m.Y H:i') : '' }}</td>
          <td>
            <div style="display:flex; gap:.4rem;">
              <form method="POST" action="{{ route('admin.newsletter.toggle', $sub->id) }}" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-secondary btn-sm">
                  {{ $sub->is_active ? 'Деактивировать' : 'Активировать' }}
                </button>
              </form>
              <form method="POST" action="{{ route('admin.newsletter.delete', $sub->id) }}" style="display:inline;" onsubmit="return confirm('Вы уверены, что хотите удалить этого подписчика?')">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm">Удалить</button>
              </form>
            </div>
          </td>
        </tr>
        @endforeach
        @if ($subscribers->isEmpty())
        <tr><td colspan="5" style="text-align:center; color:#7A5A62; padding:2rem;">Подписчиков пока нет</td></tr>
        @endif
      </tbody>
    </table>
  </div>
</div>
@endsection
