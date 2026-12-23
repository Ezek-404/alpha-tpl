@php
    $appName = config('app.name', 'COC Portal');
    $currentPage = (int) request()->input('page', 1);
    $trimmedSearch = trim((string) ($search ?? ''));

    $titleParts = ['Agent Orders & Transmittals'];
    if ($activeOrder) {
        $titleParts = ["Transmittal — Order #{$activeOrder->order_id}"];
    } elseif ($trimmedSearch !== '') {
        $titleParts[] = "Search: \"{$trimmedSearch}\"";
    }
    if ($currentPage > 1) {
        $titleParts[] = "Page {$currentPage}";
    }
    $titleParts[] = $appName;

    $ordersMetaTitle = implode(' | ', $titleParts);
    $ordersMetaDescription = $activeOrder
        ? "Validate and assign COC, policy, and OR series for Order #{$activeOrder->order_id}."
        : 'Manage agent orders, draft transmittals, and series breakdowns.';
@endphp

@section('title', $ordersMetaTitle)
@section('meta_description', $ordersMetaDescription)

<x-app-layout>
    <style>
        .orders-vivid,
        .orders-vivid h1,
        .orders-vivid h2,
        .orders-vivid h3,
        .orders-vivid p,
        .orders-vivid span,
        .orders-vivid label,
        .orders-vivid th,
        .orders-vivid td {
            color: #0f172a;
        }
        .orders-vivid input:not([type="checkbox"]),
        .orders-vivid select,
        .orders-vivid textarea {
            color: #000000 !important;
            background-color: #ffffff !important;
            border-color: #475569 !important;
            font-weight: 800 !important;
        }
        .orders-vivid input::placeholder {
            color: #334155 !important;
            opacity: 1 !important;
        }
        .orders-vivid input:not([type="checkbox"]):disabled,
        .orders-vivid select:disabled,
        .orders-vivid input[readonly] {
            color: #0f172a !important;
            background-color: #f1f5f9 !important;
            opacity: 1 !important;
        }
    </style>

    <div class="min-h-screen w-full uppercase orders-vivid"
         style="background-color: #ffffff; padding-top: 2rem; padding-bottom: 2.5rem; padding-left: 1.5rem; padding-right: 1.5rem; color: #0f172a;"
         x-data="ordersWorkflow()">
        <div class="w-full space-y-5">

            @if (session('success'))
                <div id="orders-success-banner"
                     class="rounded-md w-full flex items-center justify-between gap-4"
                     style="background-color: #dcfce7; border: 2px solid #15803d; color: #14532d; padding: 0.9rem 1.3rem;">
                    <div class="text-xs font-extrabold tracking-wider uppercase" style="color: #14532d !important;">{{ session('success') }}</div>
                    <button type="button"
                            onclick="document.getElementById('orders-success-banner').remove()"
                            class="text-xs font-extrabold uppercase px-2.5 py-1 rounded cursor-pointer"
                            style="background-color: #ffffff; color: #14532d !important; border: 1.5px solid #15803d;">
                        CLOSE
                    </button>
                </div>
            @endif

            @if ($errors->any())
                <div id="orders-error-banner"
                     class="rounded-md w-full flex items-start justify-between gap-4"
                     style="background-color: #fee2e2; border: 2px solid #b91c1c; color: #7f1d1d; padding: 0.9rem 1.3rem;">
                    <div class="text-xs font-extrabold tracking-wider uppercase space-y-1" style="color: #7f1d1d !important;">
                        @foreach ($errors->all() as $error)
                            <div style="color: #7f1d1d !important;">• {{ $error }}</div>
                        @endforeach
                    </div>
                    <button type="button"
                            onclick="document.getElementById('orders-error-banner').remove()"
                            class="text-xs font-extrabold uppercase px-2.5 py-1 rounded cursor-pointer shrink-0"
                            style="background-color: #ffffff; color: #7f1d1d !important; border: 1.5px solid #b91c1c;">
                        CLOSE
                    </button>
                </div>
            @endif

            @if ($activeOrder)
                <div class="rounded-md shadow-xs w-full"
                     style="background-color: #ffffff; border: 2px solid #14532d;">
                    <div class="flex flex-wrap items-center justify-between gap-3"
                         style="padding: 1rem 1.5rem; background-color: #dcfce7; border-bottom: 2px solid #15803d;">
                        <div>
                            <div class="text-xs font-extrabold tracking-wider uppercase" style="color: #14532d !important;">
                                TRANSMITTAL TEMPLATE — ORDER #{{ $activeOrder->order_id }}
                            </div>
                            <div class="text-[11px] font-extrabold tracking-wider uppercase mt-0.5" style="color: #14532d !important;">
                                AGENT / BRANCH: {{ strtoupper($activeOrder->agent_name) }} | DATE: {{ \Carbon\Carbon::parse($activeOrder->order_date)->format('F d, Y') }}
                            </div>
                        </div>
                        <a href="{{ route('orders.index') }}"
                           class="rounded text-xs font-extrabold tracking-wider uppercase"
                           style="background-color: #ffffff; color: #0f172a !important; border: 1.5px solid #475569; padding: 0.45rem 0.9rem;">
                            CLOSE TEMPLATE
                        </a>
                    </div>

                    <form method="POST"
                          action="{{ route('orders.saveTransmittal', $activeOrder->order_id) }}"
                          @submit="beforeSaveTransmittal($event)"
                          style="padding: 1.4rem 1.5rem;"
                          class="space-y-4">
                        @csrf

                        <div class="rounded p-3" style="background-color: #f1f5f9; border: 1.5px solid #475569;">
                            <div class="text-[11px] font-extrabold tracking-wider uppercase mb-2" style="color: #0f172a !important;">
                                REQUESTED QUANTITIES SUMMARY
                            </div>
                            <div class="flex flex-wrap gap-2 text-xs font-extrabold">
                                @foreach ($activeItems as $it)
                                    <span class="rounded px-2.5 py-1"
                                          style="background-color: #ffffff; color: #0f172a !important; border: 1.5px solid #475569;">
                                        {{ $it->item_type }}
                                        @if ($it->vehicle_type) — {{ $it->vehicle_type }} ({{ $it->class }}) @endif
                                        : {{ $it->quantity }} PCS
                                    </span>
                                @endforeach
                                <span class="rounded px-2.5 py-1"
                                      style="background-color: #dcfce7; color: #14532d !important; border: 1.5px solid #15803d;">
                                    PLASTIC: {{ $activeOrder->plastic_qty }} PCS
                                </span>
                            </div>
                        </div>

                        <div class="overflow-x-auto rounded" style="border: 1.5px solid #475569;">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr style="background-color: #e2e8f0; border-bottom: 2px solid #475569;">
                                        <th class="text-[11px] font-extrabold uppercase" style="color: #0f172a !important; padding: 0.65rem 0.75rem;">TYPE</th>
                                        <th class="text-[11px] font-extrabold uppercase" style="color: #0f172a !important; padding: 0.65rem 0.75rem;">VEHICLE</th>
                                        <th class="text-[11px] font-extrabold uppercase" style="color: #0f172a !important; padding: 0.65rem 0.75rem;">CLASS</th>
                                        <th class="text-[11px] font-extrabold uppercase" style="color: #0f172a !important; padding: 0.65rem 0.75rem;">START NO.</th>
                                        <th class="text-[11px] font-extrabold uppercase" style="color: #0f172a !important; padding: 0.65rem 0.75rem;">END NO.</th>
                                        <th class="text-[11px] font-extrabold uppercase" style="color: #0f172a !important; padding: 0.65rem 0.75rem;">PCS / PADS</th>
                                        <th class="text-[11px] font-extrabold uppercase" style="color: #0f172a !important; padding: 0.65rem 0.75rem;">VALIDATION</th>
                                        <th class="text-[11px] font-extrabold uppercase" style="color: #0f172a !important; padding: 0.65rem 0.75rem;">ACTION</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="(line, idx) in lines" :key="line.uid">
                                        <tr style="border-bottom: 1.5px solid #cbd5e1; background-color: #ffffff;">
                                            <td style="padding: 0.6rem 0.75rem;">
                                                <input type="hidden" :name="`lines[${idx}][item_type]`" :value="line.item_type">
                                                <select x-model="line.item_type"
                                                        :disabled="line.validated"
                                                        @change="resetLineValidation(line)"
                                                        class="rounded text-xs font-extrabold uppercase"
                                                        style="border: 1.5px solid #475569; padding: 0.4rem 0.5rem;">
                                                    <option value="COC">COC</option>
                                                    <option value="POLICY">POLICY</option>
                                                    <option value="OR">OR</option>
                                                </select>
                                            </td>

                                            <td style="padding: 0.6rem 0.75rem;">
                                                <template x-if="line.item_type !== 'OR'">
                                                    <div>
                                                        <input type="hidden" :name="`lines[${idx}][vehicle_type]`" :value="line.vehicle_type">
                                                        <select x-model="line.vehicle_type"
                                                                :disabled="line.validated"
                                                                @change="resetLineValidation(line)"
                                                                class="rounded text-xs font-extrabold uppercase"
                                                                style="border: 1.5px solid #475569; padding: 0.4rem 0.5rem;">
                                                            <option value="MC">MC</option>
                                                            <option value="PC">PC</option>
                                                            <option value="CV">CV</option>
                                                            <option value="TC">TC</option>
                                                        </select>
                                                    </div>
                                                </template>
                                                <span x-show="line.item_type === 'OR'" class="text-xs font-extrabold" style="color: #334155 !important;">—</span>
                                            </td>

                                            <td style="padding: 0.6rem 0.75rem;">
                                                <template x-if="line.item_type !== 'OR'">
                                                    <div>
                                                        <input type="hidden" :name="`lines[${idx}][class]`" :value="line.class">
                                                        <select x-model="line.class"
                                                                :disabled="line.validated"
                                                                @change="resetLineValidation(line)"
                                                                class="rounded text-xs font-extrabold uppercase"
                                                                style="border: 1.5px solid #475569; padding: 0.4rem 0.5rem;">
                                                            <option value="OICP">OICP</option>
                                                            <option value="ISAP">ISAP</option>
                                                        </select>
                                                    </div>
                                                </template>
                                                <span x-show="line.item_type === 'OR'" class="text-xs font-extrabold" style="color: #334155 !important;">—</span>
                                            </td>

                                            <td style="padding: 0.6rem 0.75rem;">
                                                <input type="text"
                                                       :name="`lines[${idx}][start_no]`"
                                                       x-model="line.start_no"
                                                       :readonly="line.validated"
                                                       @input="line.start_no = line.start_no.replace(/[^0-9]/g, ''); resetLineValidation(line)"
                                                       placeholder="START NO."
                                                       class="w-32 rounded text-xs font-extrabold uppercase"
                                                       style="border: 1.5px solid #475569; padding: 0.4rem 0.55rem;">
                                            </td>

                                            <td style="padding: 0.6rem 0.75rem;">
                                                <input type="text"
                                                       :name="`lines[${idx}][end_no]`"
                                                       x-model="line.end_no"
                                                       :readonly="line.validated"
                                                       @input="line.end_no = line.end_no.replace(/[^0-9]/g, ''); resetLineValidation(line)"
                                                       placeholder="END NO."
                                                       class="w-32 rounded text-xs font-extrabold uppercase"
                                                       style="border: 1.5px solid #475569; padding: 0.4rem 0.55rem;">
                                            </td>

                                            <td style="padding: 0.6rem 0.75rem;" class="text-xs font-extrabold">
                                                <span x-text="calcLineQty(line) + ' PCS'" style="color: #0f172a !important;"></span>
                                                <div class="text-[10px] font-extrabold"
                                                     style="color: #334155 !important;"
                                                     x-text="'(' + (calcLineQty(line) / 50).toFixed(2).replace(/\.00$/, '') + ' PAD)'"></div>
                                            </td>

                                            <td style="padding: 0.6rem 0.75rem;" class="text-[11px] font-extrabold max-w-xs">
                                                <span x-show="line.validated"
                                                      class="inline-block rounded px-2 py-0.5"
                                                      style="background-color: #dcfce7; color: #14532d !important; border: 1.5px solid #15803d;">
                                                    VALIDATED
                                                </span>
                                                <span x-show="!line.validated && line.message"
                                                      class="inline-block rounded px-2 py-0.5"
                                                      style="background-color: #fee2e2; color: #7f1d1d !important; border: 1.5px solid #b91c1c;"
                                                      x-text="line.message"></span>
                                                <span x-show="!line.validated && !line.message"
                                                      style="color: #1e293b !important;">PENDING CHECK</span>
                                            </td>

                                            <td style="padding: 0.6rem 0.75rem;" class="whitespace-nowrap space-x-1.5">
                                                <button type="button"
                                                        @click="validateSingleLine(line)"
                                                        :disabled="line.checking || line.validated"
                                                        class="rounded text-[11px] font-extrabold uppercase cursor-pointer disabled:opacity-50"
                                                        style="background-color: #15803d; color: #ffffff !important; border: 1.5px solid #14532d; padding: 0.35rem 0.65rem;">
                                                    <span x-text="line.checking ? 'CHECKING...' : (line.validated ? 'LOCKED' : 'VALIDATE')" style="color: #ffffff !important;"></span>
                                                </button>
                                                <button type="button"
                                                        @click="removeLine(idx)"
                                                        class="rounded text-[11px] font-extrabold uppercase cursor-pointer"
                                                        style="background-color: #fee2e2; color: #7f1d1d !important; border: 1.5px solid #b91c1c; padding: 0.35rem 0.6rem;">
                                                    REMOVE
                                                </button>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <button type="button"
                                    @click="addLine()"
                                    class="rounded text-xs font-extrabold uppercase cursor-pointer"
                                    style="background-color: #f1f5f9; color: #0f172a !important; border: 1.5px solid #475569; padding: 0.5rem 0.95rem;">
                                + ADD SERIES ROW
                            </button>

                            <div class="flex items-center gap-3">
                                <label class="text-xs font-extrabold uppercase" style="color: #0f172a !important;">PLASTIC PCS:</label>
                                <input type="number"
                                       name="plastic_qty"
                                       min="0"
                                       value="{{ $activeOrder->plastic_qty }}"
                                       class="w-28 rounded text-xs font-extrabold uppercase"
                                       style="border: 1.5px solid #475569; padding: 0.45rem 0.65rem;">
                            </div>
                        </div>

                        <div class="flex justify-end gap-2.5 pt-3" style="border-top: 2px solid #475569;">
                            <button type="submit"
                                    class="rounded text-xs font-extrabold uppercase cursor-pointer"
                                    style="background-color: #15803d; color: #ffffff !important; border: 1.5px solid #14532d; padding: 0.6rem 1.25rem;">
                                SAVE &amp; ASSIGN TRANSMITTAL
                            </button>
                        </div>
                    </form>
                </div>
            @endif

            <div class="rounded-md shadow-xs w-full"
                 style="background-color: #ffffff; border: 2px solid #475569;">
                <div class="flex items-center justify-between gap-4"
                     style="padding: 1.05rem 1.65rem; background-color: #f1f5f9; border-bottom: 2px solid #475569;">
                    <div class="flex items-center gap-2.5">
                        <span class="inline-block w-2.5 h-2.5 rounded-full" style="background-color: #14532d;"></span>
                        <h1 class="text-sm font-extrabold tracking-wider uppercase" style="color: #14532d !important;">
                            AGENT ORDERS &amp; TRANSMITTALS
                        </h1>
                    </div>
                    <button type="button"
                            @click="showCreateModal = true"
                            class="rounded text-xs font-extrabold tracking-wider uppercase cursor-pointer"
                            style="background-color: #15803d; color: #ffffff !important; border: 1.5px solid #14532d; padding: 0.55rem 1.15rem;">
                        + NEW ORDER
                    </button>
                </div>

                <div style="padding: 1.4rem 1.65rem;">
                    <form method="GET" action="{{ route('orders.index') }}" class="flex flex-col md:flex-row gap-2.5 mb-4">
                        <select name="agent_id"
                                onchange="this.form.submit()"
                                class="rounded text-xs font-extrabold uppercase md:w-60"
                                style="border: 1.5px solid #475569; padding: 0.55rem 0.75rem;">
                            <option value="">ALL AGENTS</option>
                            @foreach ($agents as $ag)
                                <option value="{{ $ag->id }}" {{ (string) $agentId === (string) $ag->id ? 'selected' : '' }}>
                                    {{ strtoupper($ag->name) }}
                                </option>
                            @endforeach
                        </select>

                        <input type="text"
                               name="search"
                               value="{{ $search }}"
                               placeholder="SEARCH AGENT OR ORDER ID..."
                               class="flex-grow rounded text-xs font-extrabold uppercase"
                               style="border: 1.5px solid #475569; padding: 0.55rem 0.85rem;">

                        <button type="submit"
                                class="rounded text-xs font-extrabold uppercase cursor-pointer"
                                style="background-color: #e2e8f0; color: #0f172a !important; border: 1.5px solid #475569; padding: 0.55rem 1rem;">
                            FILTER
                        </button>
                    </form>

                    <div class="overflow-x-auto rounded" style="border: 1.5px solid #475569;">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr style="background-color: #e2e8f0; border-bottom: 2px solid #475569;">
                                    <th class="text-[11px] font-extrabold uppercase" style="color: #0f172a !important; padding: 0.75rem 1rem;">ORDER ID</th>
                                    <th class="text-[11px] font-extrabold uppercase" style="color: #0f172a !important; padding: 0.75rem 1rem;">AGENT</th>
                                    <th class="text-[11px] font-extrabold uppercase" style="color: #0f172a !important; padding: 0.75rem 1rem;">ORDER DATE</th>
                                    <th class="text-[11px] font-extrabold uppercase" style="color: #0f172a !important; padding: 0.75rem 1rem;">POLICY QTY</th>
                                    <th class="text-[11px] font-extrabold uppercase" style="color: #0f172a !important; padding: 0.75rem 1rem;">PLASTIC QTY</th>
                                    <th class="text-[11px] font-extrabold uppercase" style="color: #0f172a !important; padding: 0.75rem 1rem;">STATUS</th>
                                    <th class="text-[11px] font-extrabold uppercase" style="color: #0f172a !important; padding: 0.75rem 1rem;">TRANSMITTAL</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($orders as $ord)
                                    @php
                                        $orderPayload = [
                                            'order_id'           => $ord->order_id,
                                            'agent_name'         => strtoupper((string) $ord->agent_name),
                                            'agent_branch'       => strtoupper((string) ($ord->agent_branch ?? $ord->branch ?? '')),
                                            'order_date'         => $ord->order_date,
                                            'ordered_policy_qty' => (int) ($ord->ordered_policy_qty ?? 0),
                                            'plastic_qty'        => (int) ($ord->plastic_qty ?? 0),
                                            'status'             => strtoupper((string) $ord->status),
                                            'remarks'            => $ord->remarks ?? '',
                                            'transmittal_url'    => route('orders.index', ['open_transmittal' => $ord->order_id]),
                                            'delete_url'         => route('orders.destroy', $ord->order_id),
                                            'print_url'          => route('orders.print', $ord->order_id),
                                            'items'              => $ord->items_list ?? [],
                                        ];
                                    @endphp
                                    <tr style="border-bottom: 1.5px solid #cbd5e1; background-color: #ffffff;">
                                        <td class="text-xs font-extrabold" style="color: #0f172a !important; padding: 0.75rem 1rem;">#{{ $ord->order_id }}</td>
                                        <td class="text-xs font-extrabold" style="color: #0f172a !important; padding: 0.75rem 1rem;">{{ strtoupper($ord->agent_name) }}</td>
                                        <td class="text-xs font-extrabold" style="color: #0f172a !important; padding: 0.75rem 1rem;">{{ $ord->order_date }}</td>
                                        <td class="text-xs font-extrabold" style="color: #14532d !important; padding: 0.75rem 1rem;">{{ $ord->ordered_policy_qty ?? 0 }}</td>
                                        <td class="text-xs font-extrabold" style="color: #0f172a !important; padding: 0.75rem 1rem;">{{ $ord->plastic_qty }}</td>
                                        <td class="text-xs font-extrabold" style="padding: 0.75rem 1rem;">
                                            <span class="rounded px-2 py-0.5 text-[11px]"
                                                  style="{{ $ord->status === 'TRANSMITTED'
                                                      ? 'background-color: #dcfce7; color: #14532d !important; border: 1.5px solid #15803d;'
                                                      : 'background-color: #fef08a; color: #713f12 !important; border: 1.5px solid #a16207;' }}">
                                                {{ $ord->status }}
                                            </span>
                                        </td>
                                        <td class="text-xs font-extrabold whitespace-nowrap" style="padding: 0.75rem 1rem;">
                                            <button type="button"
                                                    @click='openDetailsModal(@json($orderPayload))'
                                                    class="rounded px-2.5 py-1 inline-block cursor-pointer uppercase font-extrabold"
                                                    style="background-color: #dcfce7; color: #14532d !important; border: 1.5px solid #15803d;">
                                                DETAILS
                                            </button>

                                            @if (strtoupper(trim((string) $ord->status)) === 'DRAFT')
                                                <form method="POST"
                                                      action="{{ route('orders.destroy', $ord->order_id) }}"
                                                      class="inline-block ml-1.5"
                                                      onsubmit="return confirm('SIGURADO KA BA NA BUBURAHIN ANG DRAFT ORDER #{{ $ord->order_id }}?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="rounded px-2.5 py-1 inline-block cursor-pointer uppercase font-extrabold"
                                                            style="background-color: #fee2e2; color: #7f1d1d !important; border: 1.5px solid #b91c1c;">
                                                        DELETE DRAFT
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-xs font-extrabold" style="color: #0f172a !important; padding: 1.5rem;">
                                            NO ORDERS FOUND. CLICK "+ NEW ORDER" TO START.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $orders->links() }}
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= ORDER DETAILS & SERIES MODAL ================= -->
        <div x-show="showDetailsModal"
             x-cloak
             @keydown.escape.window="showDetailsModal = false"
             style="display: none; position: fixed; inset: 0; z-index: 50; background-color: rgba(15, 23, 42, 0.55); padding: 16px; overflow-y: auto;">
            <div style="position: fixed; inset: 0;" @click="showDetailsModal = false"></div>

            <div style="position: relative; width: 100%; max-width: 880px; margin: 20px auto; background-color: #ffffff; border: 2px solid #475569; border-radius: 6px; overflow: hidden; z-index: 10;">
                <div style="display: flex; align-items: center; justify-content: space-between; padding: 14px 20px; background-color: #f1f5f9; border-bottom: 2px solid #475569;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span style="display: inline-block; width: 10px; height: 10px; border-radius: 9999px; background-color: #14532d;"></span>
                        <h3 style="margin: 0; font-size: 12px; font-weight: 800; letter-spacing: 0.05em; text-transform: uppercase; color: #14532d !important;">
                            ORDER DETAILS &amp; SERIES — ORDER #<span x-text="selectedOrder ? selectedOrder.order_id : ''" style="color: #14532d !important;"></span>
                        </h3>
                    </div>
                    <button type="button"
                            @click="showDetailsModal = false"
                            style="background: transparent; border: none; font-size: 18px; font-weight: 800; cursor: pointer; line-height: 1; color: #0f172a !important;">
                        &times;
                    </button>
                </div>

                <div style="padding: 18px 20px; max-height: 80vh; overflow-y: auto;" x-show="selectedOrder">
                    <div style="display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 10px; margin-bottom: 16px;">
                        <div style="background-color: #f1f5f9; border: 1.5px solid #475569; border-radius: 5px; padding: 10px;">
                            <div style="font-size: 10px; font-weight: 800; color: #334155 !important; margin-bottom: 3px;">AGENT</div>
                            <div style="font-size: 12px; font-weight: 800; color: #0f172a !important;" x-text="selectedOrder?.agent_name"></div>
                        </div>

                        <div style="background-color: #f1f5f9; border: 1.5px solid #475569; border-radius: 5px; padding: 10px;">
                            <div style="font-size: 10px; font-weight: 800; color: #334155 !important; margin-bottom: 3px;">ORDER DATE</div>
                            <div style="font-size: 12px; font-weight: 800; color: #0f172a !important;" x-text="selectedOrder?.order_date"></div>
                        </div>

                        <div style="background-color: #f1f5f9; border: 1.5px solid #475569; border-radius: 5px; padding: 10px;">
                            <div style="font-size: 10px; font-weight: 800; color: #334155 !important; margin-bottom: 3px;">POLICY / PLASTIC PCS</div>
                            <div style="font-size: 12px; font-weight: 800; color: #14532d !important;"
                                 x-text="(selectedOrder?.ordered_policy_qty ?? 0) + ' POLICY / ' + (selectedOrder?.plastic_qty ?? 0) + ' PLASTIC'"></div>
                        </div>

                        <div style="background-color: #f1f5f9; border: 1.5px solid #475569; border-radius: 5px; padding: 10px;">
                            <div style="font-size: 10px; font-weight: 800; color: #334155 !important; margin-bottom: 3px;">STATUS</div>
                            <div>
                                <span style="display: inline-block; border-radius: 4px; padding: 2px 8px; font-size: 11px; font-weight: 800;"
                                      :style="selectedOrder?.status === 'TRANSMITTED'
                                          ? 'background-color: #dcfce7; color: #14532d !important; border: 1.5px solid #15803d;'
                                          : 'background-color: #fef08a; color: #713f12 !important; border: 1.5px solid #a16207;'"
                                      x-text="selectedOrder?.status"></span>
                            </div>
                        </div>
                    </div>

                    <div style="font-size: 11px; font-weight: 800; color: #0f172a !important; margin-bottom: 8px; text-transform: uppercase;">
                        ASSIGNED / ORDERED SERIES BREAKDOWN
                    </div>

                    <div class="overflow-x-auto rounded" style="border: 1.5px solid #475569; margin-bottom: 14px;">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr style="background-color: #e2e8f0; border-bottom: 2px solid #475569;">
                                    <th class="text-[11px] font-extrabold uppercase" style="color: #0f172a !important; padding: 0.65rem 0.85rem;">ITEM TYPE</th>
                                    <th class="text-[11px] font-extrabold uppercase" style="color: #0f172a !important; padding: 0.65rem 0.85rem;">VEHICLE</th>
                                    <th class="text-[11px] font-extrabold uppercase" style="color: #0f172a !important; padding: 0.65rem 0.85rem;">CLASS</th>
                                    <th class="text-[11px] font-extrabold uppercase" style="color: #0f172a !important; padding: 0.65rem 0.85rem;">START NO.</th>
                                    <th class="text-[11px] font-extrabold uppercase" style="color: #0f172a !important; padding: 0.65rem 0.85rem;">END NO.</th>
                                    <th class="text-[11px] font-extrabold uppercase" style="color: #0f172a !important; padding: 0.65rem 0.85rem;">QTY (PCS / PADS)</th>
                                    <th class="text-[11px] font-extrabold uppercase" style="color: #0f172a !important; padding: 0.65rem 0.85rem;">STATUS</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="item in (selectedOrder?.items || [])" :key="item.order_item_id">
                                    <tr style="border-bottom: 1.5px solid #cbd5e1; background-color: #ffffff;">
                                        <td class="text-xs font-extrabold" style="color: #14532d !important; padding: 0.6rem 0.85rem;" x-text="item.item_type"></td>
                                        <td class="text-xs font-extrabold" style="color: #0f172a !important; padding: 0.6rem 0.85rem;" x-text="item.vehicle_type"></td>
                                        <td class="text-xs font-extrabold" style="color: #0f172a !important; padding: 0.6rem 0.85rem;" x-text="item.class"></td>
                                        <td class="text-xs font-extrabold font-mono" style="color: #0f172a !important; padding: 0.6rem 0.85rem;" x-text="item.start_no"></td>
                                        <td class="text-xs font-extrabold font-mono" style="color: #0f172a !important; padding: 0.6rem 0.85rem;" x-text="item.end_no"></td>
                                        <td class="text-xs font-extrabold" style="color: #0f172a !important; padding: 0.6rem 0.85rem;"
                                            x-text="item.quantity + ' PCS (' + item.pads + ' PAD)'"></td>
                                        <td class="text-xs font-extrabold" style="padding: 0.6rem 0.85rem;">
                                            <span style="display: inline-block; border-radius: 4px; padding: 2px 7px; font-size: 10px; font-weight: 800;"
                                                  :style="item.is_validated
                                                      ? 'background-color: #dcfce7; color: #14532d !important; border: 1.5px solid #15803d;'
                                                      : 'background-color: #fef08a; color: #713f12 !important; border: 1.5px solid #a16207;'"
                                                  x-text="item.is_validated ? 'VALIDATED' : 'PENDING'"></span>
                                        </td>
                                    </tr>
                                </template>
                                <tr x-show="!selectedOrder || !selectedOrder.items || selectedOrder.items.length === 0">
                                    <td colspan="7" class="text-center text-xs font-extrabold" style="color: #0f172a !important; padding: 1.25rem;">
                                        NO SERIES ITEMS RECORDED FOR THIS ORDER.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px; padding-top: 12px; border-top: 2px solid #475569;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <a x-show="selectedOrder && selectedOrder.status !== 'TRANSMITTED'"
                               :href="selectedOrder?.transmittal_url"
                               style="display: inline-block; background-color: #fef08a; color: #713f12 !important; border: 1.5px solid #a16207; border-radius: 4px; padding: 8px 14px; font-size: 11px; font-weight: 800; text-transform: uppercase;">
                                EDIT / ASSIGN TRANSMITTAL
                            </a>

                            <form x-show="selectedOrder && selectedOrder.status === 'DRAFT'"
                                  method="POST"
                                  :action="selectedOrder?.delete_url || '#'"
                                  onsubmit="return confirm('SIGURADO KA BA NA BUBURAHIN ANG DRAFT ORDER NA ITO?');"
                                  style="margin: 0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        style="background-color: #fee2e2; color: #7f1d1d !important; border: 1.5px solid #b91c1c; border-radius: 4px; padding: 8px 14px; font-size: 11px; font-weight: 800; text-transform: uppercase; cursor: pointer;">
                                    DELETE DRAFT
                                </button>
                            </form>
                        </div>

                        <div style="display: flex; align-items: center; gap: 8px;">
                            <a :href="selectedOrder?.print_url"
                               target="_blank"
                               style="display: inline-block; background-color: #15803d; color: #ffffff !important; border: 1.5px solid #14532d; border-radius: 4px; padding: 8px 14px; font-size: 11px; font-weight: 800; text-transform: uppercase;">
                                PRINT TRANSMITTAL
                            </a>
                            <button type="button"
                                    @click="showDetailsModal = false"
                                    style="background-color: #e2e8f0; color: #0f172a !important; border: 1.5px solid #475569; border-radius: 4px; padding: 8px 14px; font-size: 11px; font-weight: 800; text-transform: uppercase; cursor: pointer;">
                                CLOSE
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= CREATE NEW ORDER MODAL ================= -->
        <div x-show="showCreateModal"
             x-cloak
             @keydown.escape.window="showCreateModal = false"
             style="display: none; position: fixed; inset: 0; z-index: 50; background-color: rgba(15, 23, 42, 0.55); padding: 16px; overflow-y: auto;">
            <div style="position: fixed; inset: 0;" @click="showCreateModal = false"></div>

            <div style="position: relative; width: 100%; max-width: 820px; margin: 16px auto; background-color: #ffffff; border: 2px solid #475569; border-radius: 6px; overflow: hidden; z-index: 10;">
                <div style="display: flex; align-items: center; justify-content: space-between; padding: 14px 20px; background-color: #f1f5f9; border-bottom: 2px solid #475569;">
                    <h3 style="margin: 0; font-size: 12px; font-weight: 800; letter-spacing: 0.05em; text-transform: uppercase; color: #14532d !important;">
                        CREATE NEW AGENT ORDER SETUP
                    </h3>
                    <button type="button"
                            @click="showCreateModal = false"
                            style="background: transparent; border: none; font-size: 18px; font-weight: 800; cursor: pointer; line-height: 1; color: #0f172a !important;">
                        &times;
                    </button>
                </div>

                <form method="POST"
                      action="{{ route('orders.store') }}"
                      style="padding: 18px 20px; max-height: 80vh; overflow-y: auto;">
                    @csrf

                    <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; margin-bottom: 14px;">
                        <div>
                            <label style="display: block; font-size: 11px; font-weight: 800; color: #0f172a !important; margin-bottom: 5px; text-transform: uppercase;">
                                AGENT
                            </label>
                            <select name="agent_id"
                                    required
                                    style="width: 100%; border: 1.5px solid #475569; border-radius: 4px; padding: 8px 10px; font-size: 12px; font-weight: 800; text-transform: uppercase; background-color: #ffffff;">
                                <option value="">SELECT AGENT...</option>
                                @foreach ($agents as $ag)
                                    <option value="{{ $ag->id }}" {{ old('agent_id') == $ag->id ? 'selected' : '' }}>
                                        {{ strtoupper($ag->name) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label style="display: block; font-size: 11px; font-weight: 800; color: #0f172a !important; margin-bottom: 5px; text-transform: uppercase;">
                                ORDER / TRANSMITTAL DATE
                            </label>
                            <input type="date"
                                   name="order_date"
                                   value="{{ old('order_date', now()->toDateString()) }}"
                                   required
                                   style="width: 100%; border: 1.5px solid #475569; border-radius: 4px; padding: 8px 10px; font-size: 12px; font-weight: 800; text-transform: uppercase; background-color: #ffffff;">
                        </div>
                    </div>

                    <div style="background-color: #f1f5f9; border: 1.5px solid #475569; border-radius: 6px; padding: 12px; margin-bottom: 14px;">
                        <div style="font-size: 11px; font-weight: 800; color: #0f172a !important; margin-bottom: 10px; text-transform: uppercase;">
                            VEHICLE TYPES (CHECK OICP / ISAP + PIECES)
                        </div>

                        <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px;">
                            @foreach (['PC', 'MC', 'CV', 'TC'] as $vType)
                                <div style="background-color: #ffffff; border: 1.5px solid #64748b; border-radius: 5px; padding: 10px;">
                                    <div style="font-size: 12px; font-weight: 800; color: #14532d !important; margin-bottom: 8px; text-transform: uppercase;">
                                        {{ $vType }}
                                    </div>

                                    @foreach (['OICP', 'ISAP'] as $cls)
                                        <div style="display: grid; grid-template-columns: 82px 1fr; align-items: center; gap: 8px; margin-bottom: 7px;">
                                            <label style="display: flex; align-items: center; gap: 6px; font-size: 11px; font-weight: 800; color: #0f172a !important; cursor: pointer; text-transform: uppercase; margin: 0;">
                                                <input type="checkbox"
                                                       name="vehicles[{{ $vType }}][{{ $cls }}][enabled]"
                                                       value="1"
                                                       x-model.boolean="vehicleSetup['{{ $vType }}']['{{ $cls }}'].enabled"
                                                       @change="if (!vehicleSetup['{{ $vType }}']['{{ $cls }}'].enabled) vehicleSetup['{{ $vType }}']['{{ $cls }}'].qty = ''"
                                                       style="width: 15px; height: 15px; cursor: pointer; accent-color: #15803d;">
                                                <span style="color: #0f172a !important;">{{ $cls }}</span>
                                            </label>

                                            <input type="number"
                                                   name="vehicles[{{ $vType }}][{{ $cls }}][qty]"
                                                   min="1"
                                                   placeholder="PCS (E.G. 50, 100)"
                                                   x-model="vehicleSetup['{{ $vType }}']['{{ $cls }}'].qty"
                                                   :disabled="!vehicleSetup['{{ $vType }}']['{{ $cls }}'].enabled"
                                                   :required="vehicleSetup['{{ $vType }}']['{{ $cls }}'].enabled"
                                                   style="width: 100%; border: 1.5px solid #475569; border-radius: 4px; padding: 5px 8px; font-size: 12px; font-weight: 800; text-transform: uppercase;">
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; margin-bottom: 14px;">
                        <div>
                            <label style="display: block; font-size: 11px; font-weight: 800; color: #0f172a !important; margin-bottom: 5px; text-transform: uppercase;">
                                OR PIECES (OPTIONAL)
                            </label>
                            <input type="number"
                                   name="or_qty"
                                   min="0"
                                   value="{{ old('or_qty', 0) }}"
                                   style="width: 100%; border: 1.5px solid #475569; border-radius: 4px; padding: 8px 10px; font-size: 12px; font-weight: 800; text-transform: uppercase; background-color: #ffffff;">
                        </div>

                        <div>
                            <label style="display: block; font-size: 11px; font-weight: 800; color: #0f172a !important; margin-bottom: 5px; text-transform: uppercase;">
                                PLASTIC PIECES (OPTIONAL)
                            </label>
                            <input type="number"
                                   name="plastic_qty"
                                   min="0"
                                   value="{{ old('plastic_qty', 0) }}"
                                   style="width: 100%; border: 1.5px solid #475569; border-radius: 4px; padding: 8px 10px; font-size: 12px; font-weight: 800; text-transform: uppercase; background-color: #ffffff;">
                        </div>
                    </div>

                    <div style="display: flex; justify-content: flex-end; gap: 8px; padding-top: 12px; border-top: 2px solid #475569;">
                        <button type="button"
                                @click="showCreateModal = false"
                                style="background-color: #e2e8f0; color: #0f172a !important; border: 1.5px solid #475569; border-radius: 4px; padding: 8px 14px; font-size: 11px; font-weight: 800; text-transform: uppercase; cursor: pointer;">
                            CANCEL
                        </button>
                        <button type="submit"
                                style="background-color: #15803d; color: #ffffff !important; border: 1.5px solid #14532d; border-radius: 4px; padding: 8px 16px; font-size: 11px; font-weight: 800; text-transform: uppercase; cursor: pointer;">
                            SAVE &amp; OPEN TRANSMITTAL
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

<script>
    function ordersWorkflow() {
        const initialItems = @json($activeItems ?? []);
        const orderId = @json($activeOrder->order_id ?? null);

        const mappedLines = initialItems.length
            ? initialItems.map((it, i) => ({
                uid: Date.now() + i,
                item_type: it.item_type,
                vehicle_type: it.vehicle_type || 'PC',
                class: it.class || 'OICP',
                start_no: it.start_no || '',
                end_no: it.end_no || '',
                expected_qty: Number(it.quantity || 0),
                validated: Boolean(it.is_validated),
                checking: false,
                message: it.is_validated ? 'VALIDATED' : ''
            }))
            : [{
                uid: Date.now(),
                item_type: 'COC',
                vehicle_type: 'PC',
                class: 'OICP',
                start_no: '',
                end_no: '',
                expected_qty: 0,
                validated: false,
                checking: false,
                message: ''
            }];

        return {
            showCreateModal: false,
            showDetailsModal: false,
            selectedOrder: null,
            orderId: orderId,
            vehicleSetup: {
                MC: { OICP: { enabled: false, qty: '' }, ISAP: { enabled: false, qty: '' } },
                PC: { OICP: { enabled: false, qty: '' }, ISAP: { enabled: false, qty: '' } },
                CV: { OICP: { enabled: false, qty: '' }, ISAP: { enabled: false, qty: '' } },
                TC: { OICP: { enabled: false, qty: '' }, ISAP: { enabled: false, qty: '' } },
            },
            lines: mappedLines,

            openDetailsModal(orderData) {
                this.selectedOrder = orderData;
                this.showDetailsModal = true;
            },

            addLine() {
                this.lines.push({
                    uid: Date.now() + Math.random(),
                    item_type: 'COC',
                    vehicle_type: 'PC',
                    class: 'OICP',
                    start_no: '',
                    end_no: '',
                    expected_qty: 0,
                    validated: false,
                    checking: false,
                    message: ''
                });
            },

            removeLine(idx) {
                if (this.lines.length === 1) {
                    this.lines[0].start_no = '';
                    this.lines[0].end_no = '';
                    this.lines[0].validated = false;
                    this.lines[0].message = '';
                    return;
                }
                this.lines.splice(idx, 1);
            },

            resetLineValidation(line) {
                line.validated = false;
                line.message = '';
            },

            calcLineQty(line) {
                const s = parseInt(line.start_no, 10);
                const e = parseInt(line.end_no, 10);
                if (!isNaN(s) && !isNaN(e) && s > 0 && e >= s) {
                    return e - s + 1;
                }
                return 0;
            },

            async validateSingleLine(line) {
                if (!this.orderId) return;
                line.checking = true;
                line.message = '';

                try {
                    const res = await fetch(`/orders/${this.orderId}/validate-line`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                        },
                        body: JSON.stringify({
                            item_type: line.item_type,
                            vehicle_type: line.item_type === 'OR' ? '' : line.vehicle_type,
                            class: line.item_type === 'OR' ? '' : line.class,
                            start_no: line.start_no,
                            end_no: line.end_no,
                            expected_qty: line.expected_qty
                        })
                    });

                    if (res.status === 419) {
                        alert('Nag-expire na ang session. Ire-reload ang page.');
                        window.location.reload();
                        return;
                    }
                    if (res.status === 401) {
                        window.location.href = '/login';
                        return;
                    }
                    if (!res.ok) {
                        throw new Error(`HTTP ${res.status}`);
                    }

                    const data = await res.json();
                    line.validated = Boolean(data.valid);
                    line.message = data.message || (data.valid ? 'VALIDATED' : 'INVALID SERIES');
                } catch (err) {
                    line.validated = false;
                    line.message = 'Error validating series.';
                } finally {
                    line.checking = false;
                }
            },

            beforeSaveTransmittal(e) {
                const unvalidated = this.lines.filter(l => !l.validated);
                if (unvalidated.length > 0) {
                    e.preventDefault();
                    alert('I-VALIDATE MUNA LAHAT NG SERIES ROWS SA TRANSMITTAL BAGO I-SAVE.');
                    return false;
                }
                return true;
            }
        };
    }
</script>
</x-app-layout>