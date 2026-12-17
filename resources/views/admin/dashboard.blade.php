@extends('layouts.admin')

@section('title', 'KADIS — Панель управления')
@section('page_title', 'Дашборд')

@section('content')
<div class="card" style="margin-bottom: 1.5rem; padding: 15px 20px;">
  <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
    <div style="font-family:var(--font); font-weight:600; color:var(--dark); font-size:13px;">⚡️ Быстрые действия:</div>
    <div style="display:flex; gap:10px; flex-wrap:wrap;">
      <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm" style="background:var(--gold); border-color:var(--gold); font-size:11px; padding:6px 12px;">+ Добавить товар</a>
      <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary btn-sm" style="font-size:11px; padding:6px 12px;">📦 Управление заказами</a>
      <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-sm" style="font-size:11px; padding:6px 12px;">👤 Список пользователей</a>
      <a href="{{ route('admin.featured-products.index') }}" class="btn btn-secondary btn-sm" style="font-size:11px; padding:6px 12px;">★ Настроить бестселлеры</a>
      <a href="{{ route('admin.featured-categories.index') }}" class="btn btn-secondary btn-sm" style="font-size:11px; padding:6px 12px;">✦ Настроить категории на главной</a>
    </div>
  </div>
</div>

<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-card-label">Выручка сегодня</div>
    <div class="stat-card-value">{{ number_format($stats['revenue_today'], 2, ',', ' ') }} р.</div>
    <div class="stat-card-sub" style="color:var(--gold); font-weight:600;">За месяц: {{ number_format($stats['revenue_month'], 2, ',', ' ') }} р.</div>
  </div>
  <div class="stat-card">
    <div class="stat-card-label">Заказов сегодня</div>
    <div class="stat-card-value">{{ $stats['orders_today'] }}</div>
    <div class="stat-card-sub">
      Склад (<a href="{{ route('admin.products.index', ['stock_filter' => 'low']) }}" style="color:#e67e22; font-weight:600;">мало: {{ $stats['low_stock'] }}</a> · <a href="{{ route('admin.products.index', ['stock_filter' => 'out']) }}" style="color:#e74c3c; font-weight:600;">нет: {{ $stats['out_of_stock'] }}</a>)
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-card-label">Средний чек ({{ $period }} дн.)</div>
    <div class="stat-card-value">{{ number_format($stats['avg_check'], 2, ',', ' ') }} р.</div>
    <div class="stat-card-sub">Всего: {{ $stats['orders_total'] }} · Возвратов: {{ $stats['refunded'] }}</div>
  </div>
  <div class="stat-card">
    <div class="stat-card-label">Бонусный фонд клуба</div>
    <div class="stat-card-value">{{ number_format($stats['loyalty_points'], 0, '', ' ') }} б.</div>
    <div class="stat-card-sub">Покупателей: {{ $stats['users_total'] }}</div>
  </div>
</div>

<!-- TODAY'S ORDERS OPERATIONAL MONITOR -->
<div class="card" style="margin-bottom: 1.5rem; padding: 22px;">
  <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom: 16px;">
    <div>
      <div style="display:flex; align-items:center; gap:10px;">
        <h2 style="font-size:16px; font-weight:600; color:var(--dark); margin:0;">📦 Заказы на сегодня ({{ date('d.m.Y') }})</h2>
        <span class="badge" style="background:#eaf4fd; color:var(--blue); font-size:11px; padding:3px 8px; border-radius:12px; font-weight:600;">
          Всего: {{ $ordersToday->count() }}
        </span>
      </div>
      <div style="display:flex; gap:12px; font-size:11px; color:var(--mid); margin-top:6px; flex-wrap:wrap;">
        <span style="color:#27ae60; font-weight:500;">🚚 До 18:00 (к сегодняшней доставке): <strong>{{ $ordersBefore18Count }}</strong></span>
        <span>•</span>
        <span style="color:#888;">🌙 После 18:00 (на завтра): <strong>{{ $ordersAfter18Count }}</strong></span>
      </div>
    </div>

    <!-- Actions & Filter Tabs -->
    <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
      <div class="today-filters" style="display:flex; border:1px solid var(--border); border-radius:3px; overflow:hidden;">
        <button type="button" class="btn-today-filter active" data-filter="all" onclick="filterTodayOrders('all', this)" style="padding:6px 12px; font-size:11px; border:none; background:var(--dark); color:#fff; cursor:pointer; font-weight:500;">
          Все ({{ $ordersToday->count() }})
        </button>
        <button type="button" class="btn-today-filter" data-filter="before18" onclick="filterTodayOrders('before18', this)" style="padding:6px 12px; font-size:11px; border:none; background:#fff; color:var(--mid); cursor:pointer; border-left:1px solid var(--border); font-weight:500;">
          ⚡️ До 18:00 ({{ $ordersBefore18Count }})
        </button>
        <button type="button" class="btn-today-filter" data-filter="after18" onclick="filterTodayOrders('after18', this)" style="padding:6px 12px; font-size:11px; border:none; background:#fff; color:var(--mid); cursor:pointer; border-left:1px solid var(--border); font-weight:500;">
          🌙 После 18:00 ({{ $ordersAfter18Count }})
        </button>
      </div>

      <button type="button" id="copyAllOrdersBtn" onclick="copyAllTodayOrders()" class="btn btn-primary" style="background:var(--gold); border-color:var(--gold); font-size:11px; padding:7px 14px; display:inline-flex; align-items:center; gap:6px; font-weight:600; cursor:pointer;">
        📋 Скопировать заказы для доставки
      </button>
    </div>
  </div>

  @if($ordersToday->isEmpty())
    <div style="padding: 2.5rem; text-align:center; background:#fafafa; border:1px dashed var(--border); border-radius:4px;">
      <div style="font-size:28px; margin-bottom:8px;">☕️</div>
      <div style="font-size:13px; font-weight:600; color:var(--dark);">Заказов на сегодня пока нет</div>
      <div style="font-size:11px; color:var(--mid); margin-top:4px;">Все заказы, оформленные покупателями до и после 18:00, автоматически отобразятся здесь.</div>
    </div>
  @else
    <div class="table-wrap">
      <table id="todayOrdersTable">
        <thead>
          <tr>
            <th>Время</th>
            <th>Номер</th>
            <th>Покупатель</th>
            <th>Доставка & Адрес</th>
            <th>Товары</th>
            <th>Сумма & Оплата</th>
            <th>Статус</th>
            <th style="text-align:right;">Действия</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($ordersToday as $order)
          @php
            $orderTime = $order->created_at ? $order->created_at->format('H:i') : '--:--';
            $isBefore18 = $orderTime <= '18:00';
          @endphp
          <tr class="today-order-row" data-cutoff="{{ $isBefore18 ? 'before18' : 'after18' }}" data-id="{{ $order->id }}" data-number="{{ $order->order_number }}">
            <td>
              <div style="font-weight:600; font-size:12px; color:var(--dark);">{{ $orderTime }}</div>
              @if ($isBefore18)
                <span style="display:inline-block; font-size:9px; background:#eafaf1; color:#27ae60; padding:1px 5px; border-radius:3px; font-weight:600; margin-top:2px;">До 18:00</span>
              @else
                <span style="display:inline-block; font-size:9px; background:#f4f4f4; color:#888; padding:1px 5px; border-radius:3px; font-weight:600; margin-top:2px;">После 18:00</span>
              @endif
            </td>
            <td>
              <a href="{{ route('admin.orders.show', $order->order_number) }}" style="font-weight:600; color:var(--dark); text-decoration:none;" onmouseover="this.style.color='var(--gold)'" onmouseout="this.style.color='var(--dark)'">
                {{ $order->order_number }}
              </a>
            </td>
            <td>
              <div style="font-weight:500; color:var(--dark);">{{ $order->customer_name }}</div>
              <a href="tel:{{ $order->customer_phone }}" style="font-size:11px; color:var(--gold); text-decoration:none;">{{ $order->customer_phone }}</a>
            </td>
            <td>
              <div style="font-size:11px; font-weight:600; color:var(--dark);">
                @if($order->delivery_method === 'courier') 🚚 Курьер (Минск)
                @elseif($order->delivery_method === 'europost') 📦 Европочта
                @elseif($order->delivery_method === 'belpost') 📮 Белпочта
                @elseif($order->delivery_method === 'pickup') 🏬 Самовывоз
                @else {{ $order->delivery_method }} @endif
              </div>
              <div style="font-size:11px; color:var(--mid); max-width:200px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" title="{{ $order->address }}">
                {{ $order->city ? $order->city . ', ' : '' }}{{ $order->address ?? '—' }}
              </div>
            </td>
            <td>
              <div style="font-size:11px; color:var(--dark); max-width:200px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" title="{{ $order->items->pluck('name')->join(', ') }}">
                @foreach($order->items->take(2) as $it)
                  <div>• {{ Str::limit($it->name, 22) }} <span style="color:var(--mid);">×{{ $it->qty }}</span></div>
                @endforeach
                @if($order->items->count() > 2)
                  <span style="font-size:10px; color:var(--gold); font-weight:500;">+ ещё {{ $order->items->count() - 2 }} поз.</span>
                @endif
              </div>
            </td>
            <td>
              <div class="td-price" style="font-size:13px; font-weight:600;">{{ number_format($order->total, 2, ',', ' ') }} р.</div>
              <div style="font-size:10px; color:var(--mid); text-transform:uppercase;">
                @if($order->payment_method === 'card') Картой онлайн
                @elseif($order->payment_method === 'cash') Наличные
                @elseif($order->payment_method === 'erip') ЕРИП
                @else {{ $order->payment_method }} @endif
              </div>
            </td>
            <td>
              <span class="badge badge-{{ $order->status }}">{{ $order->status_label }}</span>
            </td>
            <td style="text-align:right; white-space:nowrap;">
              <button type="button" onclick="openOrderModal({{ $order->id }})" class="btn btn-secondary btn-sm" title="Быстрый просмотр заказа" style="margin-right:4px;">
                👁️ Просмотр
              </button>
              <button type="button" onclick="copySingleOrder({{ $order->id }})" class="btn btn-secondary btn-sm" title="Скопировать информацию по заказу" style="margin-right:4px;">
                📋
              </button>
              <a href="{{ route('admin.orders.show', $order->order_number) }}" class="btn btn-secondary btn-sm" title="Перейти в карточку">
                →
              </a>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @endif
</div>

<!-- ANALYTICS CHARTS GRID (CONCEPT 2) -->
<div class="admin-2col-grid" style="margin-bottom: 1.5rem;">
  <!-- Sales Analytics Chart Card -->
  <div class="card" style="margin-bottom: 0; padding: 22px;">
    <div class="card-title" style="margin-bottom:15px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">
      <span style="font-weight:600; color:var(--dark);">📈 Динамика выручки и заказов ({{ $period }} дн.)</span>
      <div style="display:flex; gap:4px;">
        @foreach ([7, 14, 30, 90] as $pDays)
          <a href="{{ route('admin.dashboard', ['period' => $pDays]) }}" class="btn btn-sm {{ (int)$period === $pDays ? 'btn-primary' : '' }}" style="font-size:10px; padding:3px 8px;">{{ $pDays }} дн.</a>
        @endforeach
      </div>
    </div>
    <div style="height:270px; width:100%; position:relative;">
      <canvas id="salesChart"></canvas>
    </div>
  </div>

  <!-- Category Donut Chart Card -->
  <div class="card" style="margin-bottom: 0; padding: 22px; display:flex; flex-direction:column;">
    <div class="card-title" style="margin-bottom:15px; display:flex; justify-content:space-between; align-items:center;">
      <span style="font-weight:600; color:var(--dark);">🍩 Топ категорий продаж</span>
      <span style="font-size:11px; font-weight:normal; color:var(--gold);">Доли выручки</span>
    </div>
    <div style="height:270px; width:100%; position:relative; display:flex; align-items:center; justify-content:center;">
      <canvas id="categoryDonutChart"></canvas>
    </div>
  </div>
</div>

<div class="admin-2col-grid">

  <!-- Recent Orders Card -->
  <div class="card" style="margin-bottom: 0;">
    <div class="card-title">Последние заказы</div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Номер</th>
            <th>Клиент</th>
            <th>Сумма</th>
            <th>Статус</th>
            <th>Дата</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @foreach ($recentOrders as $order)
          <tr>
            <td><strong>{{ $order->order_number }}</strong></td>
            <td>{{ $order->customer_name }}</td>
            <td class="td-price">{{ number_format($order->total, 2, ',', ' ') }} р.</td>
            <td><span class="badge badge-{{ $order->status }}">{{ $order->status_label }}</span></td>
            <td style="white-space:nowrap;">{{ $order->created_at ? $order->created_at->format('d.m H:i') : '' }}</td>
            <td style="text-align:right; white-space:nowrap;"><a href="{{ route('admin.orders.show', $order->order_number) }}" class="btn btn-secondary btn-sm">→</a></td>
          </tr>
          @endforeach
          @if ($recentOrders->isEmpty())
          <tr><td colspan="6" style="text-align:center; color:#7A5A62; padding:2rem;">Заказов пока нет</td></tr>
          @endif
        </tbody>
      </table>
    </div>
    <div style="margin-top:1rem;">
      <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary btn-sm">Все заказы →</a>
    </div>
  </div>

  <!-- Right Column: Top Products & Low Stock Warnings -->
  <div style="display:flex; flex-direction:column; gap:1.5rem;">
    <!-- Top Products Card -->
    <div class="card" style="margin-bottom: 0;">
      <div class="card-title">Топ товаров</div>
      @if ($topProducts->isEmpty())
        <p style="color:#7A5A62; font-size:.82rem;">Данных пока нет</p>
      @else
        @foreach ($topProducts as $p)
        <div style="display:flex; justify-content:space-between; align-items:center; padding:.6rem 0; border-bottom:.5px solid rgba(168,130,62,.1);">
          <div>
            <div style="font-size:.82rem; color:var(--dark); font-weight: 500;">{{ Str::limit($p->name, 26) }}</div>
            <div style="font-size:.65rem; color:#7A5A62;">{{ $p->brand }} · продано: {{ $p->sold }} шт.</div>
          </div>
          <div class="td-price" style="font-size:.85rem; font-weight:600;">{{ number_format($p->revenue, 2, ',', ' ') }} р.</div>
        </div>
        @endforeach
      @endif
    </div>

    <!-- Low Stock Warnings Card -->
    <div class="card" style="margin-bottom: 0; border-top: 3px solid #e74c3c;">
      <div class="card-title" style="color:#e74c3c; display:flex; justify-content:space-between; align-items:center; margin-bottom: 12px;">
        <span>⚠️ Критический остаток</span>
        <span class="badge" style="background:#fce8e6; color:#a83232; font-size:10px; font-weight:600;">Нужно пополнить</span>
      </div>
      @if ($lowStockProducts->isEmpty())
        <p style="color:#7A5A62; font-size:.82rem; padding: 10px 0;">Все товары на складе в достаточном количестве.</p>
      @else
        <div style="display:flex; flex-direction:column; gap:10px;">
          @foreach ($lowStockProducts as $p)
          <div style="display:flex; justify-content:space-between; align-items:center; padding-bottom:.5rem; border-bottom:.5px solid rgba(231,76,60,.1);">
            <div style="display:flex; align-items:center; gap:8px; width:75%;">
              @if ($p->image)
                <img src="{{ $p->image }}" style="width:28px; height:28px; object-fit:cover; border-radius:3px; border: 1px solid var(--border);">
              @else
                <div style="width:28px; height:28px; background:#faf9f6; border-radius:3px; border:1px dashed var(--gold); display:flex; align-items:center; justify-content:center; color:var(--gold); font-size:8px;">✦</div>
              @endif
              <div style="overflow:hidden;">
                <div style="font-size:.78rem; color:var(--dark); font-weight: 500; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" title="{{ $p->name }}">{{ $p->name }}</div>
                <div style="font-size:.65rem; color:#7A5A62;">{{ $p->brand }}</div>
              </div>
            </div>
            <div style="text-align:right;">
              <span style="font-size:.8rem; font-weight:700; color:#e74c3c;">{{ $p->stock }} шт</span>
              <div style="font-size:.62rem; margin-top:2px;"><a href="{{ route('admin.products.edit', $p->id) }}" style="color:var(--gold); text-decoration:none; font-weight:600;">Пополнить</a></div>
            </div>
          </div>
          @endforeach
        </div>
      @endif
    </div>
  </div>

</div>

<!-- ChartJS Script CDN and Config -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('salesChart').getContext('2d');
    
    // Check if ChartJS loaded successfully
    if (typeof Chart === 'undefined') return;

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($chartLabels) !!},
            datasets: [
                {
                    label: 'Выручка (BYN)',
                    data: {!! json_encode($chartRevenue) !!},
                    borderColor: '#C9A06A', // Gold theme
                    backgroundColor: 'rgba(201, 160, 106, 0.08)',
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.35,
                    yAxisID: 'y'
                },
                {
                    label: 'Заказы (шт)',
                    data: {!! json_encode($chartOrders) !!},
                    borderColor: '#5C2D3B', // Burgundy theme
                    backgroundColor: 'rgba(92, 45, 59, 0.03)',
                    borderWidth: 1.8,
                    borderDash: [5, 4],
                    tension: 0.35,
                    yAxisID: 'y1'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        boxWidth: 15,
                        font: {
                            family: 'Instrument Sans, sans-serif',
                            size: 11
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: {
                        color: 'rgba(0, 0, 0, 0.02)'
                    },
                    ticks: {
                        font: {
                            family: 'Instrument Sans, sans-serif',
                            size: 10
                        }
                    }
                },
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    title: {
                        display: true,
                        text: 'Выручка (BYN)',
                        color: '#C9A06A',
                        font: {
                            family: 'Instrument Sans, sans-serif',
                            size: 11,
                            weight: '600'
                        }
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.04)'
                    },
                    ticks: {
                        font: {
                            family: 'Instrument Sans, sans-serif',
                            size: 10
                        }
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    title: {
                        display: true,
                        text: 'Заказы (шт)',
                        color: '#5C2D3B',
                        font: {
                            family: 'Instrument Sans, sans-serif',
                            size: 11,
                            weight: '600'
                        }
                    },
                    grid: {
                        drawOnChartArea: false
                    },
                    ticks: {
                        stepSize: 1,
                        font: {
                            family: 'Instrument Sans, sans-serif',
                            size: 10
                        }
                    }
                }
            }
        }
    });

    // 2. Category Donut Chart (Concept 2)
    const donutEl = document.getElementById('categoryDonutChart');
    if (donutEl) {
        new Chart(donutEl.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($catLabels) !!},
                datasets: [{
                    data: {!! json_encode($catValues) !!},
                    backgroundColor: [
                        '#C9A06A', // Gold
                        '#E2C799', // Champagne
                        '#5C2D3B', // Burgundy
                        '#8B4356'  // Rose
                    ],
                    borderWidth: 2,
                    borderColor: '#ffffff',
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 12,
                            padding: 14,
                            font: {
                                family: 'Montserrat, sans-serif',
                                size: 10
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return ' ' + context.label + ': ' + context.parsed.toLocaleString('ru-RU') + ' BYN';
                            }
                        }
                    }
                }
            }
        });
    }
});

// JSON DATA OF TODAY'S ORDERS FOR INSTANT CLIENT-SIDE ACTIONS (Europe/Minsk formatted)
window.todayOrdersData = {!! json_encode($ordersTodayJson) !!};
window.todayCurrentFilter = 'all';

// 1. FILTERING TODAY'S ORDERS TABLE
function filterTodayOrders(filter, btn) {
    window.todayCurrentFilter = filter;
    
    // Toggle active state on buttons
    document.querySelectorAll('.btn-today-filter').forEach(b => {
        b.classList.remove('active');
        b.style.background = '#fff';
        b.style.color = 'var(--mid)';
    });
    if (btn) {
        btn.classList.add('active');
        btn.style.background = 'var(--dark)';
        btn.style.color = '#fff';
    }

    // Toggle rows visibility
    const rows = document.querySelectorAll('.today-order-row');
    rows.forEach(row => {
        const cutoff = row.getAttribute('data-cutoff');
        if (filter === 'all' || cutoff === filter) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

// 2. HELPER FORMATTERS
function getDeliveryLabel(method) {
    if (method === 'courier') return 'Курьер (Минск)';
    if (method === 'europost') return 'Европочта';
    if (method === 'belpost') return 'Белпочта';
    if (method === 'pickup') return 'Самовывоз (ул. Лобанка, 81)';
    return method || '—';
}

function getPaymentLabel(method) {
    if (method === 'card') return 'Банковской картой онлайн';
    if (method === 'cash') return 'Наличными при получении';
    if (method === 'erip') return 'ЕРИП';
    return method || '—';
}

function formatSingleOrderText(order, index = null) {
    const timeStr = order.time_formatted || '';
    const isBefore18 = timeStr <= '18:00';
    const cutoffTag = isBefore18 ? '⚡️ До 18:00' : '🌙 После 18:00';
    
    const indexPrefix = index ? `[№ ${index}] ` : '';
    let itemsStr = '';
    if (order.items && order.items.length) {
        itemsStr = order.items.map(it => `   • ${it.name} (${it.qty} шт) — ${parseFloat(it.price).toFixed(2)} BYN`).join('\n');
    } else {
        itemsStr = '   • (Товары не указаны)';
    }

    const fullAddr = [order.city, order.address, order.zip].filter(Boolean).join(', ');

    return `${indexPrefix}Заказ #${order.order_number} (${timeStr} ${cutoffTag})
👤 Клиент: ${order.customer_name || 'Не указан'}
📞 Телефон: ${order.customer_phone || 'Не указан'}
🚚 Доставка: ${getDeliveryLabel(order.delivery_method)}
📍 Адрес: ${fullAddr || 'Самовывоз'}
💳 Оплата: ${getPaymentLabel(order.payment_method)} (${order.payment_status === 'paid' ? 'Оплачен' : 'Не оплачен'})
💰 Сумма: ${parseFloat(order.total).toFixed(2)} BYN (товары: ${parseFloat(order.subtotal).toFixed(2)} BYN, доставка: ${parseFloat(order.shipping).toFixed(2)} BYN)
🛍️ Товары:
${itemsStr}
💬 Комментарий: ${order.comment ? order.comment : '—'}`;
}

// 3. COPY ALL ORDERS TO CLIPBOARD
async function copyAllTodayOrders() {
    const filter = window.todayCurrentFilter || 'all';
    let filteredOrders = window.todayOrdersData || [];
    
    if (filter === 'before18') {
        filteredOrders = filteredOrders.filter(o => (o.time_formatted || '') <= '18:00');
    } else if (filter === 'after18') {
        filteredOrders = filteredOrders.filter(o => (o.time_formatted || '') > '18:00');
    }

    if (!filteredOrders.length) {
        showAdminToast('Нет заказов для копирования по выбранному фильтру', true);
        return;
    }

    const filterName = filter === 'before18' ? 'ДО 18:00 (К ВЕЧЕРНЕЙ ДОСТАВКЕ)' : (filter === 'after18' ? 'ПОСЛЕ 18:00 (НА ЗАВТРА)' : 'ВСЕ НА СЕГОДНЯ');
    const totalSum = filteredOrders.reduce((acc, o) => acc + parseFloat(o.total || 0), 0);
    const dateStr = new Date().toLocaleDateString('ru-RU');

    let text = `📦 KADIS — СВОДКА ЗАКАЗОВ НА ДОСТАВКУ (${dateStr})
Фильтр: ${filterName}
Всего заказов: ${filteredOrders.length} | Общая сумма: ${totalSum.toFixed(2)} BYN
═════════════════════════════════════════════════════\n\n`;

    filteredOrders.forEach((order, idx) => {
        text += formatSingleOrderText(order, idx + 1) + '\n─────────────────────────────────────────────────────\n\n';
    });

    try {
        await navigator.clipboard.writeText(text);
        
        // Button feedback
        const btn = document.getElementById('copyAllOrdersBtn');
        if (btn) {
            const origHtml = btn.innerHTML;
            btn.innerHTML = `✓ Скопировано (${filteredOrders.length})!`;
            btn.style.background = '#27ae60';
            btn.style.borderColor = '#27ae60';
            setTimeout(() => {
                btn.innerHTML = origHtml;
                btn.style.background = 'var(--gold)';
                btn.style.borderColor = 'var(--gold)';
            }, 3000);
        }

        showAdminToast(`Информация по ${filteredOrders.length} заказам скопирована в буфер обмена!`);
    } catch (e) {
        console.error('Clipboard error:', e);
        fallbackCopyText(text);
    }
}

// 4. COPY SINGLE ORDER
async function copySingleOrder(orderId) {
    const order = (window.todayOrdersData || []).find(o => o.id === orderId);
    if (!order) return;

    const text = formatSingleOrderText(order);
    try {
        await navigator.clipboard.writeText(text);
        showAdminToast(`Заказ #${order.order_number} скопирован в буфер!`);
    } catch (e) {
        fallbackCopyText(text);
    }
}

function fallbackCopyText(text) {
    const ta = document.createElement('textarea');
    ta.value = text;
    ta.style.position = 'fixed';
    ta.style.left = '-9999px';
    document.body.appendChild(ta);
    ta.focus();
    ta.select();
    try {
        document.execCommand('copy');
        showAdminToast('Информация скопирована в буфер обмена!');
    } catch (err) {
        showAdminToast('Не удалось скопировать. Скопируйте вручную.', true);
    }
    document.body.removeChild(ta);
}

// 5. QUICK VIEW MODAL
function openOrderModal(orderId) {
    const order = (window.todayOrdersData || []).find(o => o.id === orderId);
    if (!order) return;

    document.getElementById('modalOrderNum').textContent = '#' + order.order_number;
    document.getElementById('modalOrderDate').textContent = order.created_at_formatted || '—';
    document.getElementById('modalOrderStatus').textContent = order.status_label || order.status;
    document.getElementById('modalOrderStatus').className = 'badge badge-' + order.status;
    
    document.getElementById('modalCustName').textContent = order.customer_name || '—';
    document.getElementById('modalCustPhone').textContent = order.customer_phone || '—';
    document.getElementById('modalCustPhone').href = 'tel:' + (order.customer_phone || '');
    document.getElementById('modalCustEmail').textContent = order.customer_email || '—';

    document.getElementById('modalDelivery').textContent = getDeliveryLabel(order.delivery_method);
    const fullAddr = [order.city, order.address, order.zip].filter(Boolean).join(', ');
    document.getElementById('modalAddress').textContent = fullAddr || 'Самовывоз (ул. Лобанка, 81)';
    
    document.getElementById('modalPayment').textContent = getPaymentLabel(order.payment_method) + ' (' + (order.payment_status === 'paid' ? 'Оплачен' : 'Не оплачен') + ')';
    document.getElementById('modalSubtotal').textContent = parseFloat(order.subtotal || 0).toFixed(2) + ' р.';
    document.getElementById('modalShipping').textContent = parseFloat(order.shipping || 0).toFixed(2) + ' р.';
    document.getElementById('modalDiscount').textContent = parseFloat(order.discount || 0).toFixed(2) + ' р.';
    document.getElementById('modalTotal').textContent = parseFloat(order.total || 0).toFixed(2) + ' р.';

    document.getElementById('modalComment').textContent = order.comment ? order.comment : 'Нет комментария';
    document.getElementById('modalAdminNote').textContent = order.admin_note ? order.admin_note : 'Нет заметок';

    // Populate items table
    const itemsTbody = document.getElementById('modalItemsTbody');
    itemsTbody.innerHTML = '';
    if (order.items && order.items.length) {
        order.items.forEach(it => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td style="font-weight:500; color:var(--dark);">${it.name} <div style="font-size:10px; color:var(--mid);">${it.brand || ''}</div></td>
                <td>${parseFloat(it.price).toFixed(2)} р.</td>
                <td><strong>×${it.qty}</strong></td>
                <td class="td-price" style="font-weight:600;">${parseFloat(it.total).toFixed(2)} р.</td>
            `;
            itemsTbody.appendChild(tr);
        });
    } else {
        itemsTbody.innerHTML = '<tr><td colspan="4" style="text-align:center; color:var(--mid);">Товары не найдены</td></tr>';
    }

    // Set buttons actions
    document.getElementById('modalCopySingleBtn').onclick = () => copySingleOrder(order.id);
    document.getElementById('modalFullEditBtn').href = '/admin/orders/' + order.order_number;

    // Show modal
    document.getElementById('orderQuickViewModal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeOrderModal() {
    document.getElementById('orderQuickViewModal').style.display = 'none';
    document.body.style.overflow = '';
}

// 6. TOAST NOTIFICATION
function showAdminToast(msg, isError = false) {
    let toast = document.getElementById('adminToast');
    if (!toast) {
        toast = document.createElement('div');
        toast.id = 'adminToast';
        toast.style.position = 'fixed';
        toast.style.bottom = '24px';
        toast.style.right = '24px';
        toast.style.padding = '12px 20px';
        toast.style.borderRadius = '4px';
        toast.style.color = '#fff';
        toast.style.fontFamily = 'var(--font)';
        toast.style.fontSize = '12px';
        toast.style.boxShadow = '0 6px 20px rgba(0,0,0,0.15)';
        toast.style.zIndex = '9999';
        toast.style.transition = 'all 0.3s ease';
        toast.style.display = 'flex';
        toast.style.alignItems = 'center';
        toast.style.gap = '8px';
        document.body.appendChild(toast);
    }
    toast.style.background = isError ? '#e74c3c' : '#27ae60';
    toast.innerHTML = (isError ? '⚠️ ' : '✓ ') + msg;
    toast.style.opacity = '1';
    toast.style.transform = 'translateY(0)';
    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(10px)';
    }, 3500);
}

// Close modal on ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeOrderModal();
});
</script>

<!-- QUICK VIEW MODAL COMPONENT -->
<div id="orderQuickViewModal" style="display:none; position:fixed; top:0; left:0; right:0; bottom:0; background:rgba(0,0,0,0.55); z-index:999; align-items:center; justify-content:center; padding:20px; backdrop-filter:blur(3px);" onclick="if(event.target === this) closeOrderModal();">
  <div style="background:#fff; width:100%; max-width:760px; max-height:90vh; overflow-y:auto; border-radius:6px; box-shadow:0 15px 40px rgba(0,0,0,0.25); display:flex; flex-direction:column;">
    
    <!-- Modal Header -->
    <div style="padding:18px 24px; border-bottom:1px solid var(--border); display:flex; justify-content:space-between; align-items:center; background:#fafafa;">
      <div style="display:flex; align-items:center; gap:12px;">
        <h3 style="margin:0; font-size:16px; font-weight:600; color:var(--dark);">Заказ <span id="modalOrderNum" style="color:var(--gold);">#---</span></h3>
        <span id="modalOrderStatus" class="badge">---</span>
      </div>
      <div style="display:flex; align-items:center; gap:12px;">
        <span id="modalOrderDate" style="font-size:11px; color:var(--mid);">---</span>
        <button type="button" onclick="closeOrderModal()" style="background:none; border:none; font-size:22px; line-height:1; cursor:pointer; color:var(--mid);" title="Закрыть (Esc)">×</button>
      </div>
    </div>

    <!-- Modal Body -->
    <div style="padding:22px 24px; flex:1; overflow-y:auto; font-size:12px;">
      
      <!-- Customer & Delivery info 2-columns -->
      <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:20px; background:#fcfcfc; padding:16px; border:1px solid var(--border); border-radius:4px;">
        <div>
          <div style="font-size:10px; text-transform:uppercase; letter-spacing:1px; color:var(--light); font-weight:600; margin-bottom:8px;">👤 Покупатель</div>
          <div id="modalCustName" style="font-weight:600; font-size:13px; color:var(--dark); margin-bottom:4px;">---</div>
          <div>Тел: <a id="modalCustPhone" href="#" style="color:var(--gold); font-weight:500; text-decoration:none;">---</a></div>
          <div>Email: <span id="modalCustEmail" style="color:var(--mid);">---</span></div>
        </div>
        <div>
          <div style="font-size:10px; text-transform:uppercase; letter-spacing:1px; color:var(--light); font-weight:600; margin-bottom:8px;">🚚 Доставка и адрес</div>
          <div id="modalDelivery" style="font-weight:600; color:var(--dark); margin-bottom:4px;">---</div>
          <div id="modalAddress" style="color:var(--mid); line-height:1.4;">---</div>
        </div>
      </div>

      <!-- Items Table -->
      <div style="margin-bottom:20px;">
        <div style="font-size:10px; text-transform:uppercase; letter-spacing:1px; color:var(--light); font-weight:600; margin-bottom:8px;">🛍️ Состав заказа</div>
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Наименование товара</th>
                <th>Цена</th>
                <th>Кол-во</th>
                <th>Сумма</th>
              </tr>
            </thead>
            <tbody id="modalItemsTbody">
            </tbody>
          </table>
        </div>
      </div>

      <!-- Payment & Totals -->
      <div style="display:grid; grid-template-columns:1.2fr 1fr; gap:20px; margin-bottom:20px;">
        <div>
          <div style="font-size:10px; text-transform:uppercase; letter-spacing:1px; color:var(--light); font-weight:600; margin-bottom:8px;">💳 Оплата</div>
          <div id="modalPayment" style="font-weight:500; color:var(--dark); margin-bottom:10px;">---</div>
          
          <div style="font-size:10px; text-transform:uppercase; letter-spacing:1px; color:var(--light); font-weight:600; margin-bottom:4px;">💬 Комментарий клиента</div>
          <div id="modalComment" style="font-style:italic; color:var(--mid); background:#fafafa; padding:8px 10px; border-radius:3px; border:1px solid #f0f0f0;">---</div>
        </div>
        <div style="background:#fafafa; padding:14px; border:1px solid var(--border); border-radius:4px; display:flex; flex-direction:column; justify-content:space-between;">
          <div>
            <div style="display:flex; justify-content:space-between; margin-bottom:4px;">
              <span>Подытог:</span>
              <strong id="modalSubtotal">0.00 р.</strong>
            </div>
            <div style="display:flex; justify-content:space-between; margin-bottom:4px;">
              <span>Доставка:</span>
              <strong id="modalShipping">0.00 р.</strong>
            </div>
            <div style="display:flex; justify-content:space-between; margin-bottom:8px; color:#27ae60;">
              <span>Скидка:</span>
              <strong id="modalDiscount">0.00 р.</strong>
            </div>
          </div>
          <div style="border-top:1px solid var(--border); padding-top:8px; display:flex; justify-content:space-between; align-items:baseline;">
            <span style="font-size:13px; font-weight:600; color:var(--dark);">ИТОГО К ОПЛАТЕ:</span>
            <span id="modalTotal" class="td-price" style="font-size:18px; font-weight:700; color:var(--gold);">0.00 р.</span>
          </div>
        </div>
      </div>

      <!-- Admin Note info -->
      <div>
        <div style="font-size:10px; text-transform:uppercase; letter-spacing:1px; color:var(--light); font-weight:600; margin-bottom:4px;">📝 Заметка администратора</div>
        <div id="modalAdminNote" style="color:var(--mid); font-size:11px;">---</div>
      </div>

    </div>

    <!-- Modal Footer Actions -->
    <div style="padding:14px 24px; border-top:1px solid var(--border); display:flex; justify-content:space-between; align-items:center; background:#fafafa;">
      <button type="button" id="modalCopySingleBtn" class="btn btn-secondary" style="font-weight:600; display:inline-flex; align-items:center; gap:6px;">
        📋 Скопировать этот заказ
      </button>
      <div style="display:flex; gap:10px;">
        <button type="button" onclick="closeOrderModal()" class="btn btn-secondary">
          Закрыть
        </button>
        <a id="modalFullEditBtn" href="#" class="btn btn-primary" style="background:var(--dark); color:#fff; text-decoration:none;">
          Перейти в полный редактор заказа →
        </a>
      </div>
    </div>

  </div>
</div>
@endsection

