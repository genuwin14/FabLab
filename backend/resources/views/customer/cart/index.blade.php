@extends('layout.app')

@section('content')
    <div class="d-flex vh-100" style="background-color: #f8f9fa; overflow: hidden;">
        <!-- Desktop Sidebar -->
        <aside class="d-none d-md-block border-end border-white border-opacity-10 shadow-sm position-fixed top-0 start-0 h-100" style="width: 280px; z-index: 1040; background-color: #05111a;">
            @include('customer.partials.sidebar')
        </aside>

        <!-- Spacer for fixed sidebar -->
        <div class='d-none d-md-block sidebar-spacer flex-shrink-0' style='width: 280px;'></div>

        <!-- Spacer for fixed sidebar -->
        

        <!-- Mobile Sidebar (Offcanvas) -->
        <div class="offcanvas offcanvas-start border-0" tabindex="-1" id="customerSidebarOffcanvas"
            aria-labelledby="customerSidebarOffcanvasLabel" style="width: 280px; background-color: #0e2e45;">
            <div class="offcanvas-body p-0 overflow-hidden">
                @include('customer.partials.sidebar')
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-grow-1 d-flex flex-column" style="background-color: #f1f4f8; overflow: hidden;">
            <!-- Top Navbar -->
            <header class="sticky-top" style="z-index: 1030;">
                @include('customer.partials.navbar')
            </header>

            <!-- Page Content -->
            <main class="flex-grow-1 p-3 p-md-4" style="overflow-y: auto;">
                <div class="container-fluid">
                    <div class="row g-3 g-md-4">
                        <!-- Cart Items Column -->
                        <div class="col-lg-8">
                            <div class="card border-0 shadow-sm rounded-4 mb-4">
                                <div class="card-header bg-white border-bottom p-3 p-md-4">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h5 class="fw-bold mb-0 text-dark">Your Shopping Cart</h5>
                                        <span class="badge bg-primary rounded-pill" id="cartTotalCount">{{ collect($cart)->sum('quantity') }}
                                            Items</span>
                                    </div>
                                </div>
                                <div class="card-body p-0">
                                    @if(count($cart) > 0)
                                        <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0 cart-table">
                                                <thead class="bg-light text-muted small text-uppercase fw-bold">
                                                    <tr>
                                                        <th class="ps-4 py-3 border-0" style="width: 50px;">
                                                            <input type="checkbox" class="form-check-input shadow-sm curs-pointer" id="selectAll" checked>
                                                        </th>
                                                        <th class="py-3 border-0">Product</th>
                                                        <th class="py-3 border-0">Price</th>
                                                        <th class="py-3 border-0">Quantity</th>
                                                        <th class="py-3 border-0">Subtotal</th>
                                                        <th class="pe-4 py-3 border-0 text-end">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php $total = 0; @endphp
                                                    @foreach($cart as $id => $item)
                                                        @php $subtotal = $item['price'] * $item['quantity'];
                                                        $total += $subtotal; @endphp
                                                        <tr data-id="{{ $id }}" data-price="{{ $item['price'] }}">
                                                            <td class="ps-4 py-4 border-bottom-0">
                                                                <input type="checkbox" class="form-check-input shadow-sm curs-pointer item-checkbox" 
                                                                    value="{{ $id }}" 
                                                                    data-subtotal="{{ $subtotal }}" 
                                                                    checked>
                                                            </td>
                                                            <td class="py-4 border-bottom-0">
                                                                <div class="d-flex align-items-center">
                                                                    <div class="rounded-3 overflow-hidden me-3 border"
                                                                        style="width: 60px; height: 60px;">
                                                                        <img src="{{ $item['image'] ?: asset('img/FABLAB-LOGO.png') }}"
                                                                            class="w-100 h-100 object-fit-cover"
                                                                            alt="{{ $item['name'] }}">
                                                                    </div>
                                                                    <div>
                                                                        <h6 class="fw-bold text-dark mb-1">{{ $item['name'] }}</h6>
                                                                        <div class="d-flex align-items-center gap-2">
                                                                            <div class="small text-muted">{{ $item['sku'] }}</div>
                                                                            @if(!empty($item['variant']))
                                                                                {{-- The size and colour this line is for. --}}
                                                                                <span class="badge bg-light text-dark border tiny rounded-pill fw-semibold">{{ $item['variant'] }}</span>
                                                                            @endif
                                                                            @if(isset($item['custom_design_id']))
                                                                                <span class="badge bg-soft-primary text-primary border border-primary-subtle tiny rounded-pill">Custom Design</span>
                                                                            @endif
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td class="py-4 border-bottom-0">
                                                                <span
                                                                    class="fw-medium">₱{{ number_format($item['price'], 2) }}</span>
                                                            </td>
                                                            <td class="py-4 border-bottom-0" style="min-width: 130px;">
                                                                <div class="input-group input-group-sm rounded-pill overflow-hidden border"
                                                                    style="width: 110px;">
                                                                    <button class="btn btn-light border-0 px-2 btn-decrease"
                                                                        type="button"><i class="bi bi-dash"></i></button>
                                                                    <input type="number"
                                                                        class="form-control border-0 text-center fw-bold bg-white cart-quantity shadow-none"
                                                                        value="{{ $item['quantity'] }}" min="1">
                                                                    <button class="btn btn-light border-0 px-2 btn-increase"
                                                                        type="button"><i class="bi bi-plus"></i></button>
                                                                </div>
                                                            </td>
                                                            <td class="py-4 border-bottom-0">
                                                                <span
                                                                    class="fw-bold text-primary cart-subtotal">₱{{ number_format($subtotal, 2) }}</span>
                                                            </td>
                                                            <td class="pe-4 py-4 border-bottom-0 text-end">
                                                                <button
                                                                    class="btn btn-light text-danger btn-sm table-action-btn border-0 shadow-sm btn-remove-item">
                                                                    <i class="bi bi-trash"></i>
                                                                </button>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <div class="text-center py-5">
                                            <div class="mb-4">
                                                <i class="bi bi-cart3 text-muted display-1 opacity-25"></i>
                                            </div>
                                            <h4 class="fw-bold text-dark">Your cart is empty</h4>
                                            <p class="text-muted">Looks like you haven't added anything to your cart yet.</p>
                                            <a href="{{ route('customer.shop') }}"
                                                class="btn btn-primary rounded-pill px-5 fw-bold mt-3 shadow-sm">
                                                Go to Shop
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <a href="{{ route('customer.shop') }}" class="text-primary text-decoration-none fw-bold small">
                                <i class="bi bi-arrow-left me-1"></i> Continue Shopping
                            </a>
                        </div>

                        <!-- Summary Column -->
                        <div class="col-lg-4">
                            <div class="card border-0 shadow-sm rounded-4 sticky-top cart-summary-card" style="top: 100px;">
                                <div class="card-header bg-white border-bottom p-3 p-md-4">
                                    <h5 class="fw-bold mb-0 text-dark">Order Summary</h5>
                                </div>
                                <div class="card-body p-3 p-md-4">
                                    <div class="d-flex justify-content-between mb-3">
                                        <span class="text-muted">Subtotal</span>
                                        <span class="fw-medium" id="summarySubtotal">₱{{ number_format($total ?? 0, 2) }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-3">
                                        <span class="text-muted">Estimated Tax</span>
                                        <span class="fw-medium">₱0.00</span>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold small text-uppercase text-muted">How are you paying?</label>

                                        <div class="checkout-option mb-2">
                                            <input class="form-check-input" type="radio" name="payment_method"
                                                id="paymentMethodCash" value="cash" checked>
                                            <label class="form-check-label" for="paymentMethodCash">
                                                <span class="fw-semibold">PAXS</span>
                                                <span class="d-block text-muted">Pay over the counter against your transaction slip.</span>
                                            </label>
                                        </div>

                                        <div class="checkout-option">
                                            <input class="form-check-input" type="radio" name="payment_method"
                                                id="paymentMethodPr" value="pr">
                                            <label class="form-check-label" for="paymentMethodPr">
                                                <span class="fw-semibold">Purchase Request (PR)</span>
                                                <span class="d-block text-muted">For departments buying through CSPC procurement.</span>
                                            </label>
                                        </div>
                                    </div>

                                    <div class="alert alert-info border-0 rounded-3 mb-4 d-flex align-items-start" data-notice="cash">
                                        <i class="bi bi-info-circle-fill me-2 fs-5 mt-1"></i>
                                        <div class="small">
                                            <strong>Payment Notice:</strong><br>
                                            After placing your order, a transaction slip will be generated. Please present this slip at <strong>PAXS</strong> for payment.
                                        </div>
                                    </div>

                                    {{-- Hidden with d-none rather than the hidden attribute: these alerts carry
                                         d-flex, and Bootstrap's display utilities are !important, so they would
                                         win over the browser's default for [hidden] and show both notices. --}}
                                    <div class="alert alert-warning border-0 rounded-3 mb-4 d-none align-items-start" data-notice="pr">
                                        <i class="bi bi-clock-history me-2 fs-5 mt-1"></i>
                                        <div class="small">
                                            <strong>Purchase Request:</strong><br>
                                            File your PR with <strong>{{ config('fablab.procurement_email') }}</strong>, then enter the PR number on your order.
                                            You have <strong>{{ config('fablab.pr_deadline_days') }} days</strong> — the order is held until the number arrives, and closes if it doesn't.
                                        </div>
                                    </div>

                                    {{-- Who the order is for. A Purchase Request is filed by an
                                         office, so choosing one selects Office and locks Personal
                                         out — see syncOrderedFor() below. --}}
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold small text-uppercase text-muted">Who is this order for?</label>

                                        <div class="checkout-option mb-2">
                                            <input class="form-check-input" type="radio" name="ordered_for"
                                                id="orderedForPersonal" value="personal" checked>
                                            <label class="form-check-label" for="orderedForPersonal">
                                                <span class="fw-semibold">Personal</span>
                                                <span class="d-block text-muted">You are buying this for yourself.</span>
                                            </label>
                                        </div>

                                        <div class="checkout-option">
                                            <input class="form-check-input" type="radio" name="ordered_for"
                                                id="orderedForOffice" value="office">
                                            <label class="form-check-label" for="orderedForOffice">
                                                <span class="fw-semibold">Office</span>
                                                <span class="d-block text-muted">For a CSPC office or department.</span>
                                            </label>
                                        </div>

                                        <div class="mt-2 d-none" id="officeField">
                                            <label for="officeInput" class="visually-hidden">Office name</label>
                                            <input type="text" id="officeInput" class="form-control" maxlength="255"
                                                list="officeSuggestions" autocomplete="off"
                                                placeholder="e.g. Office of the Registrar">
                                            <datalist id="officeSuggestions">
                                                @foreach($pastOffices as $pastOffice)
                                                    <option value="{{ $pastOffice }}"></option>
                                                @endforeach
                                            </datalist>
                                            <div class="form-text d-none" id="officePrHint">
                                                A Purchase Request is filed by an office, so name the office buying this.
                                            </div>
                                        </div>
                                    </div>

                                    {{-- How the customer hears about this order besides the bell,
                                         which always rings. The boxes start as they were on the
                                         customer's last order — see CartController::updateDefaults(). --}}
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold small text-uppercase text-muted">How should we update you?</label>

                                        <div class="checkout-option mb-2">
                                            <input class="form-check-input" type="checkbox" id="notifyEmail" value="1"
                                                {{ $updates['email'] ? 'checked' : '' }}>
                                            <label class="form-check-label" for="notifyEmail">
                                                <span class="fw-semibold">Email</span>
                                                <span class="d-block text-muted text-break">Updates go to {{ auth()->user()->email }}, and so does your transaction slip.</span>
                                            </label>
                                        </div>

                                        <div class="checkout-option">
                                            <input class="form-check-input" type="checkbox" id="notifySms" value="1"
                                                {{ $updates['sms'] ? 'checked' : '' }} {{ $updates['phone'] ? '' : 'disabled' }}>
                                            <label class="form-check-label" for="notifySms">
                                                <span class="fw-semibold">SMS</span>
                                                @if($updates['phone'])
                                                    <span class="d-block text-muted">Texts go to {{ $updates['phone'] }}.</span>
                                                @else
                                                    <span class="d-block text-muted">There is no phone number on your account. Add one in your
                                                        <a href="#" data-bs-toggle="modal" data-bs-target="#profileModal">Profile</a> to get texts.</span>
                                                @endif
                                            </label>
                                        </div>

                                        <div class="form-text">You'll always see updates in the bell and on My Orders.</div>
                                    </div>

                                    <hr class="my-4 opacity-50">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5 class="fw-bold mb-0">Estimated Total</h5>
                                        <h4 class="fw-bold text-primary mb-0" id="summaryTotal">₱{{ number_format($total ?? 0, 2) }}</h4>
                                    </div>

                                    {{-- The panel: the cost the system gives is an estimate, and the
                                         shop confirms it. Said here, where the customer commits to it. --}}
                                    <div class="estimate-callout mb-4" role="note">
                                        <i class="bi bi-exclamation-circle-fill"></i>
                                        <div>
                                            <strong>This is an estimate, not the final price.</strong>
                                            FabLab reviews your order and confirms the final amount before you pay.
                                            The confirmed amount is the one on your transaction slip.
                                        </div>
                                    </div>

                                    <form id="checkoutForm" action="{{ route('customer.cart.checkout') }}" method="POST">
                                        @csrf
                                        <div id="selectedItemsContainer"></div>
                                        <button type="submit" id="checkoutBtn" class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow-sm mb-3" {{ count($cart) == 0 ? 'disabled' : '' }}>
                                            Proceed to Checkout
                                        </button>
                                    </form>
                                    <p class="text-center text-muted small mb-0">
                                        <i class="bi bi-shield-check me-1"></i> Secure checkout powered by FABLAB
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    @include('customer.cart.components.delete-modal')
    @include('customer.cart.components.checkout-preview-modal')
    @include('customer.cart.components.approval-modal')

    <style>
        /* The estimate warning under the total: the one thing on this card
           the customer must not miss before checking out. */
        .estimate-callout {
            display: flex;
            align-items: flex-start;
            gap: 0.6rem;
            padding: 0.75rem 0.9rem;
            border-left: 4px solid #ffc508;
            border-radius: 8px;
            background: #fff8e0;
            color: #5c4a03;
            font-size: 0.82rem;
            line-height: 1.4;
        }
        .estimate-callout i { color: #e0a800; font-size: 1.05rem; line-height: 1.2; }
        .estimate-callout strong { color: #0e2e45; display: block; }

        .checkout-option {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            padding: 12px 14px;
            border: 1px solid #dee2e6;
            border-radius: 12px;
            cursor: pointer;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }
        .checkout-option:hover { background-color: #f8f9fa; }
        .checkout-option:has(input:checked) {
            border-color: var(--bs-primary, #0e2e45);
            background-color: rgba(14, 46, 69, 0.04);
        }
        .checkout-option .form-check-input { margin-top: 0.15rem; flex-shrink: 0; }
        .checkout-option .form-check-label { cursor: pointer; font-size: 0.875rem; }
        .checkout-option .form-check-label .text-muted { font-size: 0.78rem; line-height: 1.3; }
        /* Personal while a Purchase Request is chosen: shown, but out of reach. */
        .checkout-option:has(input:disabled) { opacity: 0.5; cursor: not-allowed; }
        .checkout-option:has(input:disabled):hover { background-color: transparent; }
        .checkout-option:has(input:disabled) .form-check-label { cursor: not-allowed; }

        /* Hide spin buttons */
        .cart-quantity::-webkit-outer-spin-button,
        .cart-quantity::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        .cart-quantity[type=number] {
            -moz-appearance: textfield;
        }

        .cart-quantity:focus {
            box-shadow: none;
        }

        .btn-light:hover {
            background-color: #f1f4f8;
        }
        
        .curs-pointer {
            cursor: pointer;
        }

        .custom-radio-box {
            border: 1px solid #dee2e6;
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            transition: all 0.2s ease;
        }
        
        .custom-radio-box:not(.disabled-payment):hover {
            border-color: #0d6efd;
            background-color: #f8fbff;
        }

        .custom-radio-box:has(.form-check-input:checked) {
            border-color: #0d6efd;
            background-color: #f0f7ff;
            box-shadow: 0 2px 4px rgba(13, 110, 253, 0.05);
        }

        .disabled-payment {
            background-color: #f8f9fa;
            opacity: 0.7;
            cursor: not-allowed;
        }

        /* ============================================
           Mobile responsiveness ( < lg / 992px )
           See ResponsiveMobileNote.md (§5c table-in-card, §6 modal)
           ============================================ */
        @media (max-width: 991.98px) {
            /* Cart table sits in a card WITH a header, so no edge-to-edge
               negative margins (§5c) — just stop columns squishing and
               let the user swipe horizontally instead. */
            .cart-table {
                min-width: 620px;
            }
            .cart-table th,
            .cart-table td {
                white-space: nowrap;
            }
            .cart-table th:nth-child(2),
            .cart-table td:nth-child(2) {
                min-width: 200px;
            }

            /* Once the summary stacks below the cart, sticky just makes it
               jump around — pin it off. */
            .cart-summary-card {
                position: static !important;
                top: auto !important;
            }

            /* Approval modal's p-5 is huge on a phone. */
            #approvalModal .modal-dialog {
                margin: 0.5rem;
            }
            #approvalModal .modal-body {
                padding: 1.5rem !important;
            }
            #approvalModal .btn {
                padding-top: 0.6rem !important;
                padding-bottom: 0.6rem !important;
            }
        }

        /* Dark mode (partials/dark-theme): the rules above, for a dark page. */
        [data-bs-theme="dark"] .estimate-callout { background: #373015; color: #f9e186; }
        [data-bs-theme="dark"] .estimate-callout strong { color: #95c6e9; }
        [data-bs-theme="dark"] .checkout-option { border: 1px solid rgba(255, 255, 255, 0.1); }
        [data-bs-theme="dark"] .checkout-option:hover { background-color: var(--fl-surface-2); }
        [data-bs-theme="dark"] .btn-light:hover { background-color: var(--fl-surface-2); }
        [data-bs-theme="dark"] .custom-radio-box { border: 1px solid rgba(255, 255, 255, 0.1); }
        [data-bs-theme="dark"] .custom-radio-box:not(.disabled-payment):hover { background-color: var(--fl-surface-2); }
        [data-bs-theme="dark"] .custom-radio-box:has(.form-check-input:checked) { background-color: #152537; }
        [data-bs-theme="dark"] .disabled-payment { background-color: var(--fl-surface-2); }
    </style>

    @push('scripts')
    <script>
        $(document).ready(function () {
            
            // --- Selection Logic ---
            function updateSummary() {
                let total = 0;
                let count = 0;
                
                $('.item-checkbox:checked').each(function() {
                    total += parseFloat($(this).data('subtotal'));
                    count++;
                });
                
                let formattedTotal = '₱' + total.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
                
                $('#summarySubtotal').text(formattedTotal);
                $('#summaryTotal').text(formattedTotal);
                
                // Disable checkout if no items selected
                if (count === 0) {
                    $('#checkoutBtn').prop('disabled', true);
                } else {
                    $('#checkoutBtn').prop('disabled', false);
                }
            }

            // Select All Toggle
            $('#selectAll').on('change', function() {
                $('.item-checkbox').prop('checked', $(this).is(':checked'));
                updateSummary();
            });

            // Individual Checkbox Click
            $('.item-checkbox').on('change', function() {
                if (!$(this).is(':checked')) {
                    $('#selectAll').prop('checked', false);
                } else if ($('.item-checkbox:checked').length === $('.item-checkbox').length) {
                    $('#selectAll').prop('checked', true);
                }
                updateSummary();
            });

            // --- Who the order is for ---
            // A Purchase Request is always an office's, so choosing it selects
            // Office and takes Personal off the table until PAXS is back.
            function syncOrderedFor() {
                const isPr = $('input[name="payment_method"]:checked').val() === 'pr';

                if (isPr) {
                    $('#orderedForOffice').prop('checked', true);
                }
                $('#orderedForPersonal').prop('disabled', isPr);

                $('#officeField').toggleClass('d-none', !$('#orderedForOffice').is(':checked'));
                $('#officePrHint').toggleClass('d-none', !isPr);
            }

            function orderedFor() {
                const forOffice = $('#orderedForOffice').is(':checked');

                return {
                    forOffice: forOffice,
                    office: forOffice ? $.trim($('#officeInput').val()) : '',
                };
            }

            // The browser may restore the radios on a back-navigation.
            syncOrderedFor();

            // --- How the customer wants to hear about the order ---
            function updateChoice() {
                return {
                    email: $('#notifyEmail').is(':checked'),
                    // A disabled box (no phone number) never counts, even if
                    // the browser restored it ticked.
                    sms: $('#notifySms').is(':checked:enabled'),
                };
            }

            $('input[name="ordered_for"]').on('change', function () {
                syncOrderedFor();
                if (orderedFor().forOffice && !orderedFor().office) {
                    $('#officeInput').trigger('focus');
                }
            });

            // --- Preview & Checkout Logic ---
            $('#checkoutBtn').on('click', function(e) {
                e.preventDefault();

                const selectedItems = $('.item-checkbox:checked');
                if (selectedItems.length === 0) {
                     showToast('Please select at least one item.', 'error');
                     return;
                }

                // Asked here rather than after Confirm, so the preview slip
                // never shows an order the server would turn down.
                const isPr = $('input[name="payment_method"]:checked').val() === 'pr';
                const buyer = orderedFor();
                if (buyer.forOffice && !buyer.office) {
                    showToast(isPr
                        ? 'A Purchase Request is filed by an office. Enter which office this order is for.'
                        : 'Enter which office this order is for.', 'error');
                    $('#officeInput').trigger('focus');
                    return;
                }

                $('#previewOrderedFor').text(buyer.forOffice ? buyer.office : 'Personal');
                $('#previewChannel').text(isPr ? 'Procurement' : 'PAXS');
                $('[data-preview-next]').each(function () {
                    this.hidden = $(this).data('preview-next') !== (isPr ? 'pr' : 'cash');
                });

                // Worded like Order::updates_via, which the order shows later.
                const updates = updateChoice();
                const ways = [updates.email && 'Email', updates.sms && 'SMS'].filter(Boolean);
                $('#previewUpdates').text(ways.length ? ways.join(' + ') : 'In-app only');
                $('[data-preview-slip-email]').prop('hidden', !updates.email);

                // Populate Preview Modal
                const previewBody = $('#previewItemsBody');
                previewBody.empty();
                let checkTotal = 0;

                selectedItems.each(function() {
                    const row = $(this).closest('tr');
                    const name = row.find('h6').text();
                    const qty = row.find('.cart-quantity').val();
                    const subtotal = parseFloat($(this).data('subtotal'));
                    checkTotal += subtotal;

                    const previewRow = `
                        <tr>
                            <td><span class="fw-medium text-dark">${name}</span></td>
                            <td class="text-center text-muted">x${qty}</td>
                            <td class="text-end text-dark">₱${subtotal.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</td>
                        </tr>
                    `;
                    previewBody.append(previewRow);
                });

                $('#previewTotal').text('₱' + checkTotal.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));

                // Show Modal
                const previewModal = new bootstrap.Modal(document.getElementById('checkoutPreviewModal'));
                previewModal.show();
            });

            // Swap the payment notice to match the chosen method.
            $('input[name="payment_method"]').on('change', function () {
                const method = $('input[name="payment_method"]:checked').val();
                $('[data-notice]').each(function () {
                    // Swap both classes explicitly — leaving d-flex on a hidden
                    // alert pits two !important display rules against each other.
                    const show = $(this).data('notice') === method;
                    $(this).toggleClass('d-none', !show).toggleClass('d-flex', show);
                });

                syncOrderedFor();
                if (method === 'pr' && !orderedFor().office) {
                    $('#officeInput').trigger('focus');
                }
            });

            // Confirm Place Order
            $('#confirmPlaceOrderBtn').on('click', function() {
                const btn = $(this);
                btn.prop('disabled', true).text('Processing...');

                // Collect selected items
                let selectedItems = [];
                $('.item-checkbox:checked').each(function() {
                    selectedItems.push($(this).val());
                });

                $.ajax({
                    url: "{{ route('customer.cart.checkout') }}",
                    method: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        selected_items: selectedItems,
                        payment_method: $('input[name="payment_method"]:checked').val() || 'cash',
                        ordered_for: $('input[name="ordered_for"]:checked').val() || 'personal',
                        office: orderedFor().office,
                        notify_email: updateChoice().email ? 1 : 0,
                        notify_sms: updateChoice().sms ? 1 : 0
                    },
                    success: function(response) {
                        if (response.success) {
                            // Hide preview modal
                            const previewModalEl = document.getElementById('checkoutPreviewModal');
                            const previewModal = bootstrap.Modal.getInstance(previewModalEl);
                            if (previewModal) {
                                previewModal.hide();
                            }

                            // Show approval modal, with the copy that matches
                            // what the order is actually waiting on.
                            const outcome = response.awaiting_pr ? 'pr' : 'cash';
                            $('[data-checkout-outcome]').each(function () {
                                this.hidden = $(this).data('checkout-outcome') !== outcome;
                            });

                            const approvalModal = new bootstrap.Modal(document.getElementById('approvalModal'));
                            approvalModal.show();
                        } else {
                             showToast(response.message || 'Checkout failed', 'error');
                             btn.prop('disabled', false).text('Confirm Order');
                        }
                    },
                    error: function(xhr) {
                        btn.prop('disabled', false).text('Confirm Order');
                        let msg = 'Checkout failed';
                        if(xhr.responseJSON && xhr.responseJSON.message) {
                            msg = xhr.responseJSON.message;
                        }
                        showToast(msg, 'error');
                    }
                });
            });


            // --- Existing Cart Logic ---

            // Store initial value on focus to allow revert on error
            $('.cart-quantity').on('focus', function() {
                $(this).data('previous-val', $(this).val());
            });

            // Input Change
            $('.cart-quantity').on('change', function() {
                const row = $(this).closest('tr');
                const id = row.data('id');
                let qty = parseInt($(this).val());
                const previousQty = $(this).data('previous-val') || 1;
                
                if (isNaN(qty) || qty < 1) {
                    qty = 1;
                    // updateRowUI will set the value
                }
                
                updateCart(id, qty, row, previousQty);
                // Update previous value for next change (will be reverted if error occurs)
                $(this).data('previous-val', qty); 
            });

            // Increase Quantity
            $('.btn-increase').on('click', function () {
                const row = $(this).closest('tr');
                const id = row.data('id');
                const input = row.find('.cart-quantity');
                let qty = parseInt(input.val());
                if(isNaN(qty)) qty = 0;
                
                const previousQty = qty;
                const newQty = qty + 1;
                
                updateCart(id, newQty, row, previousQty);
            });

            // Decrease Quantity
            $('.btn-decrease').on('click', function () {
                const row = $(this).closest('tr');
                const id = row.data('id');
                const input = row.find('.cart-quantity');
                let qty = parseInt(input.val());
                if(isNaN(qty)) qty = 2; 
                
                if (qty > 1) {
                    const previousQty = qty;
                    const newQty = qty - 1;
                    updateCart(id, newQty, row, previousQty);
                }
            });

            // Remove Item
            let itemIdToDelete = null;
            $('.btn-remove-item').on('click', function () {
                itemIdToDelete = $(this).closest('tr').data('id');
                const deleteModal = new bootstrap.Modal(document.getElementById('deleteItemModal'));
                deleteModal.show();
            });

            $('#confirmDeleteBtn').on('click', function() {
                if (itemIdToDelete) {
                    removeItem(itemIdToDelete);
                }
            });

            function updateRowUI(row, qty) {
                const price = parseFloat(row.data('price'));
                const subtotal = price * qty;
                
                // Update Input Value
                row.find('.cart-quantity').val(qty);
                
                // Update Subtotal Text
                row.find('.cart-subtotal').text('₱' + subtotal.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
                
                // Update Checkbox Data
                row.find('.item-checkbox').data('subtotal', subtotal);
                
                // Update Badge Count
                let totalQty = 0;
                $('.cart-quantity').each(function() {
                    totalQty += parseInt($(this).val()) || 0;
                });
                $('#cartTotalCount').text(totalQty + ' Items');

                // Recalculate Summary
                updateSummary();
            }

            function updateCart(id, qty, row, previousQty) {
                // Optimistic UI Update
                updateRowUI(row, qty);

                // Send Request
                $.ajax({
                    url: "{{ route('customer.cart.update') }}",
                    method: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        product_id: id,
                        quantity: qty
                    },
                    success: function (response) {
                        // Success - UI already updated
                        console.log('Cart updated successfully');
                    },
                    error: function (xhr) {
                        // Revert on error
                        showToast(xhr.responseJSON.message || 'Error updating cart', 'error');
                        
                        // Revert UI to previous state if available
                        if (previousQty !== undefined) {
                            updateRowUI(row, previousQty);
                            // Also revert the stored data for input change tracking
                            row.find('.cart-quantity').data('previous-val', previousQty);
                        } else {
                            // Fallback if no previous state (shouldn't happen with new logic)
                            location.reload();
                        }
                    }
                });
            }

            function removeItem(id) {
                $.ajax({
                    url: "{{ route('customer.cart.remove') }}",
                    method: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        product_id: id
                    },
                    success: function () {
                        location.reload();
                    },
                    error: function (xhr) {
                         showToast(xhr.responseJSON.message || 'Error removing item', 'error');
                    }
                });
            }
        });
    </script>
    @endpush
@endsection