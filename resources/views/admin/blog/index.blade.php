@extends('layouts.admin')

@section('title', 'KADIS — Блог')
@section('page_title', 'Статьи блога')

@section('content')
<div style="display:flex; justify-content:flex-end; margin-bottom:1.5rem;">
  <a href="{{ route('admin.blog.create') }}" class="btn btn-primary">+ Написать статью</a>
</div>

<div class="card">
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Название статьи</th>
          <th>Категория</th>
          <th>Время чтения</th>
          <th>Главная</th>
          <th>Опубликовано</th>
          <th>Дата публикации</th>
          <th>Действия</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($posts as $post)
        <tr>
          <td>
            <div class="td-name">{{ $post->title }}</div>
            <div style="font-size:.7rem; color:#7A5A62; max-width:400px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">{{ $post->excerpt }}</div>
          </td>
          <td>{{ $post->category ?? 'Без категории' }}</td>
          <td>{{ $post->read_time }} мин.</td>
          <td>
            <span class="badge" style="background:{{ $post->is_featured ? '#FFF3CD' : '#F4F4F4' }}; color:{{ $post->is_featured ? '#856404' : '#555' }}">
              {{ $post->is_featured ? 'Да' : 'Нет' }}
            </span>
          </td>
          <td>
            <span class="badge" style="background:{{ $post->is_published ? '#D4EDDA' : '#F8D7DA' }}; color:{{ $post->is_published ? '#155724' : '#721C24' }}">
              {{ $post->is_published ? 'Да' : 'Нет' }}
            </span>
          </td>
          <td>{{ $post->published_at ? $post->published_at->format('d.m.Y H:i') : 'Не опубликовано' }}</td>
          <td>
            <div style="display:flex; gap:.4rem;">
              <a href="{{ route('admin.blog.edit', $post->id) }}" class="btn btn-secondary btn-sm">Ред.</a>
              <form method="POST" action="{{ route('admin.blog.toggle', $post->id) }}" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-secondary btn-sm">
                  {{ $post->is_published ? 'Снять с публикации' : 'Опубликовать' }}
                </button>
              </form>
              <form method="POST" action="{{ route('admin.blog.delete', $post->id) }}" style="display:inline;" onsubmit="return confirm('Вы уверены, что хотите удалить эту статью?')">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm">Удалить</button>
              </form>
            </div>
          </td>
        </tr>
        @endforeach
        @if ($posts->isEmpty())
        <tr><td colspan="7" style="text-align:center; color:#7A5A62; padding:2rem;">Статей пока нет</td></tr>
        @endif
      </tbody>
    </table>
  </div>
</div>
@endsection
