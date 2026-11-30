@php
    $isIn = fn ($t) => $t->transaction_cat === 'ايداع' || $t->transaction_type === 'بنك/ايداع';
    $bankIn = $bank['transactions']->filter($isIn);
    $bankOut = $bank['transactions']->reject($isIn);
    $methods = ['card' => 'كارت', 'wallet' => 'محفظة'];
@endphp
@extends('layouts.master')
@section('title', 'الخزنة والبنك والأونلاين')
@section('content')
    <x-nb.page title="الخزنة والبنك والأونلاين" subtitle="كل فلوس الجمعية في مكان واحد" :crumbs="['التقارير']">
        <x-slot:actions>
            <x-nb.button variant="ghost" icon="printer" onclick="window.print()">طباعة</x-nb.button>
        </x-slot:actions>
    </x-nb.page>

    <div class="nb-stack">
        <x-nb.stats>
            <x-nb.stat label="الخزنة" :value="number_format($safe['netSafeAmount'])" unit="ج.م" icon="archive" :main="$tab === 'safe'" />
            <x-nb.stat label="البنك" :value="number_format($bank['bankAmount'])" unit="ج.م" icon="home" :main="$tab === 'bank'" />
            <x-nb.stat label="المحفظة الأونلاين" :value="number_format($online['onlineAmount'])" unit="ج.م" icon="credit-card" tone="gold" :main="$tab === 'online'" note="مستني Paymob يحوّله للبنك" />
        </x-nb.stats>

        <x-nb.card flush>
            <div class="nb-tabs" data-nb-tabs role="tablist">
                <button type="button" @class(['is-on' => $tab === 'safe']) data-nb-tab="#tab-safe" role="tab" aria-selected="{{ $tab === 'safe' ? 'true' : 'false' }}"><i data-feather="archive"></i>الخزنة <em>{{ $safe['transactions']->count() }}</em></button>
                <button type="button" @class(['is-on' => $tab === 'bank']) data-nb-tab="#tab-bank" role="tab" aria-selected="{{ $tab === 'bank' ? 'true' : 'false' }}"><i data-feather="home"></i>البنك <em>{{ $bank['transactions']->count() }}</em></button>
                <button type="button" @class(['is-on' => $tab === 'online']) data-nb-tab="#tab-online" role="tab" aria-selected="{{ $tab === 'online' ? 'true' : 'false' }}"><i data-feather="credit-card"></i>المحفظة الأونلاين <em>{{ $online['transactions']->count() }}</em></button>
            </div>

            {{-- Safe --}}
            <div id="tab-safe" role="tabpanel" @if ($tab !== 'safe') hidden @endif>
                <div class="nb-stack" style="padding: 14px">
                    <x-nb.stats>
                        <x-nb.stat label="صافي الخزنة الحالي" :value="number_format($safe['netSafeAmount'])" unit="ج.م" icon="archive" main />
                        <x-nb.stat label="الإشتراكات المحصلة" :value="number_format($safe['sumSubscriptionsAmount'])" unit="ج.م" icon="calendar" tone="green" />
                        <x-nb.stat label="التبرعات المحصلة" :value="number_format($safe['sumDonationsAmount'])" unit="ج.م" icon="heart" tone="gold" />
                        <x-nb.stat label="إجمالي الخارج" :value="number_format($safe['withdrawalsAmount'])" unit="ج.م" icon="arrow-up-right" tone="terra" note="مصروفات وتحويلات للبنك" />
                    </x-nb.stats>
                    <x-nb.card title="حركات الخزنة" :subtitle="number_format($safe['transactions']->count()).' حركة'" icon="list" flush>
                        <x-slot:actions>
                            <div class="nb-chips">
                                <a href="#" class="nb-chip is-on" data-nb-filter="#safe-table" data-col="3" data-value="">الكل</a>
                                <a href="#" class="nb-chip" data-nb-filter="#safe-table" data-col="3" data-value="ايداع">داخل</a>
                                <a href="#" class="nb-chip" data-nb-filter="#safe-table" data-col="3" data-value="سحب">خارج</a>
                            </div>
                            <x-nb.button variant="gold" icon="repeat" open="#safe-to-bank">تحويل للبنك</x-nb.button>
                        </x-slot:actions>
                        <x-nb.table id="safe-table" :order="[[0, 'desc']]" :page-length="25">
                            <thead>
                                <tr>
                                    <th>التاريخ</th>
                                    <th>النوع</th>
                                    <th>البند</th>
                                    <th>الاتجاه</th>
                                    <th>عضوية</th>
                                    <th>الإيصال</th>
                                    <th class="is-end">المبلغ</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($safe['transactions'] as $transaction)
                                    <tr>
                                        <td class="nb-num nb-nowrap" data-order="{{ $transaction->payment_date }} {{ str_pad((string) $transaction->id, 9, '0', STR_PAD_LEFT) }}">{{ $transaction->payment_date ?? '—' }}</td>
                                        <td><x-nb.badge tone="teal">{{ $transaction->transaction_type }}</x-nb.badge></td>
                                        <td>{{ $transaction->item }}</td>
                                        <td>
                                            @if ($isIn($transaction))
                                                <x-nb.badge tone="green" dot>ايداع</x-nb.badge>
                                            @else
                                                <x-nb.badge tone="terra" dot>سحب</x-nb.badge>
                                            @endif
                                        </td>
                                        <td class="nb-num">{{ $transaction->member_id ?? '—' }}</td>
                                        <td>
                                            @if ($transaction->proof_url)
                                                <a href="{{ $transaction->proof_url }}" target="_blank" rel="noopener" class="nb-row"><i data-feather="paperclip"></i>إثبات</a>
                                            @else
                                                <span class="nb-num">{{ $transaction->inv_no ?? '—' }}</span>
                                            @endif
                                        </td>
                                        <td class="is-end nb-nowrap {{ $isIn($transaction) ? 'nb-in' : 'nb-out' }}" data-order="{{ $transaction->amount }}">{{ $isIn($transaction) ? '+' : '−' }}<x-nb.money :value="$transaction->amount" /></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </x-nb.table>
                    </x-nb.card>
                </div>
            </div>

            {{-- Bank --}}
            <div id="tab-bank" role="tabpanel" @if ($tab !== 'bank') hidden @endif>
                <div class="nb-stack" style="padding: 14px">
                    <x-nb.stats>
                        <x-nb.stat label="رصيد البنك" :value="number_format($bank['bankAmount'])" unit="ج.م" icon="home" main />
                        <x-nb.stat label="إيداعات" :value="number_format($bankIn->sum('amount'))" unit="ج.م" icon="arrow-down-left" tone="green" :note="$bankIn->count().' حركة'" />
                        <x-nb.stat label="مسحوب للخزنة" :value="number_format($bankOut->sum('amount'))" unit="ج.م" icon="arrow-up-right" tone="terra" :note="$bankOut->count().' حركة'" />
                    </x-nb.stats>
                    <x-nb.card title="حركات البنك" icon="list" flush>
                        <x-slot:actions>
                            <x-nb.button variant="gold" icon="repeat" open="#bank-to-safe">سحب للخزنة</x-nb.button>
                        </x-slot:actions>
                        @if ($bank['transactions']->isEmpty())
                            <x-nb.empty icon="home" title="لسه مفيش حركات على البنك" />
                        @else
                            <x-nb.table id="bank-table" :order="[[0, 'desc']]">
                                <thead>
                                    <tr>
                                        <th>التاريخ</th>
                                        <th>البيان</th>
                                        <th>الاتجاه</th>
                                        <th>الإثبات</th>
                                        <th class="is-end">المبلغ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($bank['transactions'] as $item)
                                        <tr>
                                            <td class="nb-num nb-nowrap">{{ $item->payment_date }}</td>
                                            <td class="nb-strong">{{ $item->item }}</td>
                                            <td>
                                                @if ($isIn($item))
                                                    <x-nb.badge tone="green" dot>ايداع</x-nb.badge>
                                                @else
                                                    <x-nb.badge tone="terra" dot>سحب</x-nb.badge>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($item->proof_url)
                                                    <a href="{{ $item->proof_url }}" target="_blank" rel="noopener" class="nb-row"><i data-feather="paperclip"></i>عرض</a>
                                                @else
                                                    <span class="nb-muted">—</span>
                                                @endif
                                            </td>
                                            <td class="is-end nb-nowrap {{ $isIn($item) ? 'nb-in' : 'nb-out' }}" data-order="{{ $item->amount }}">{{ $isIn($item) ? '+' : '−' }}<x-nb.money :value="$item->amount" /></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </x-nb.table>
                        @endif
                    </x-nb.card>
                </div>
            </div>

            {{-- Online wallet --}}
            <div id="tab-online" role="tabpanel" @if ($tab !== 'online') hidden @endif>
                <div class="nb-stack" style="padding: 14px">
                    <x-nb.stats>
                        <x-nb.stat label="مستني يتحوّل للبنك" :value="number_format($online['onlineAmount'])" unit="ج.م" icon="credit-card" tone="gold" main />
                        <x-nb.stat label="اتحصّل الشهر ده" :value="number_format($online['collectedThisMonth'])" unit="ج.م" icon="arrow-down-left" tone="green" />
                        <x-nb.stat label="مصاريف تحويل دفعها الأعضاء" :value="number_format($online['feesThisMonth'], 2)" unit="ج.م" icon="percent" tone="teal" note="الشهر ده · بتروح لـ Paymob" />
                        <x-nb.stat label="آخر تحويل للبنك" :value="$online['lastSettlement'] ?? '—'" icon="calendar" tone="terra" />
                    </x-nb.stats>
                    <x-nb.card title="حركات المحفظة الأونلاين" :subtitle="number_format($online['transactions']->count()).' حركة'" icon="list" flush>
                        <x-slot:actions>
                            <x-nb.button variant="gold" icon="repeat" open="#online-to-bank">تسجيل تحويل Paymob للبنك</x-nb.button>
                        </x-slot:actions>
                        @if ($online['transactions']->isEmpty())
                            <x-nb.empty icon="credit-card" title="لسه مفيش مدفوعات أونلاين" text="أول ما عضو يدفع من التطبيق هتظهر هنا." />
                        @else
                            <x-nb.table id="online-table" :order="[[0, 'desc']]" :page-length="25">
                                <thead>
                                    <tr>
                                        <th>التاريخ</th>
                                        <th>العضو / البيان</th>
                                        <th>البند</th>
                                        <th>الطريقة</th>
                                        <th class="is-end">المبلغ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($online['transactions'] as $item)
                                        <tr>
                                            <td class="nb-num nb-nowrap" data-order="{{ $item->payment_date }} {{ str_pad((string) $item->id, 9, '0', STR_PAD_LEFT) }}">{{ $item->payment_date ?? '—' }}</td>
                                            <td class="nb-strong">{{ $item->subscriber?->name ?? $item->transaction_type }}</td>
                                            <td>{{ $item->item }}</td>
                                            <td>
                                                @if ($isIn($item))
                                                    <x-nb.badge tone="teal">{{ $methods[$item->payment_method] ?? ($item->payment_method ?: 'أونلاين') }}</x-nb.badge>
                                                @else
                                                    <x-nb.badge tone="terra" dot>تحويل للبنك</x-nb.badge>
                                                @endif
                                            </td>
                                            <td class="is-end nb-nowrap {{ $isIn($item) ? 'nb-in' : 'nb-out' }}" data-order="{{ $item->amount }}">{{ $isIn($item) ? '+' : '−' }}<x-nb.money :value="$item->amount" /></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </x-nb.table>
                        @endif
                    </x-nb.card>
                </div>
            </div>
        </x-nb.card>
    </div>
@endsection

@push('modals')
    <x-nb.modal id="safe-to-bank" title="تحويل مبلغ من الخزنة إلى البنك" icon="repeat" :action="route('withdraw')" files submit="تأكيد التحويل">
        <div class="nb-form-grid">
            <x-nb.field label="المبلغ" name="amount" type="number" min="1" :max="$safe['netSafeAmount']" required :hint="'المتاح في الخزنة '.number_format($safe['netSafeAmount']).' ج.م'" />
            <x-nb.field label="تاريخ التحويل" name="transaction_date" type="date" :value="now()->toDateString()" />
            <x-nb.field label="إثبات الإيداع (صورة)" name="proof_img" type="file" accept="image/*" required span="full" />
            <div class="nb-alert nb-span-full"><i data-feather="info"></i><span>هتتسجل حركتين: سحب من الخزنة وإيداع في البنك بنفس المبلغ.</span></div>
        </div>
    </x-nb.modal>

    <x-nb.modal id="bank-to-safe" title="سحب مبلغ من البنك إلى الخزنة" icon="repeat" :action="route('bank.withdraw')" files submit="تأكيد السحب">
        <div class="nb-form-grid">
            <x-nb.field label="المبلغ" name="amount" type="number" min="1" :max="$bank['bankAmount']" required :hint="'الرصيد '.number_format($bank['bankAmount']).' ج.م'" />
            <x-nb.field label="تاريخ السحب" name="payment_date" type="date" :value="now()->toDateString()" />
            <x-nb.field label="إثبات السحب (صورة)" name="proof_img" type="file" accept="image/*" required span="full" />
        </div>
    </x-nb.modal>

    <x-nb.modal id="online-to-bank" title="تسجيل تحويل Paymob إلى البنك" icon="repeat" :action="route('online.settle')" files submit="تأكيد التحويل">
        <div class="nb-form-grid">
            <x-nb.field label="المبلغ اللي وصل البنك" name="amount" type="number" min="1" :max="$online['onlineAmount']" required :hint="'المستني في المحفظة '.number_format($online['onlineAmount']).' ج.م'" />
            <x-nb.field label="تاريخ التحويل" name="transaction_date" type="date" :value="now()->toDateString()" />
            <x-nb.field label="إثبات التحويل (صورة من كشف الحساب)" name="proof_img" type="file" accept="image/*" required span="full" />
            <div class="nb-alert nb-span-full"><i data-feather="info"></i><span>هتتسجل حركتين: خروج من المحفظة الأونلاين ودخول في البنك بنفس المبلغ.</span></div>
        </div>
    </x-nb.modal>
@endpush
