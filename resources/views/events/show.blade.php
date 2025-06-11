@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-10 col-xl-8">
                <!-- Event Header -->
                <div class="card shadow-lg border-0 mb-4">
                    @if ($event->image)
                        <div class="position-relative">
                            <img src="{{ Storage::url($event->image) }}" alt="{{ $event->title }}" class="card-img-top"
                                style="height: 400px; object-fit: cover;">
                            <div class="position-absolute top-0 start-0 w-100 h-100"
                                style="background: linear-gradient(to bottom, rgba(0,0,0,0.3), rgba(0,0,0,0.1));"></div>
                        </div>
                    @endif

                    <div class="card-body p-4 p-md-5">
                        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start mb-4">
                            <div class="flex-grow-1 mb-3 mb-lg-0">
                                <h1 class="display-4 fw-bold text-dark mb-4">
                                    {{ $event->title }}
                                </h1>

                                <div class="d-flex flex-column flex-md-row gap-3 text-muted mb-4">
                                    <!-- Date & Time -->
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-calendar-event fs-5 me-2 text-primary"></i>
                                        <span class="fw-medium">{{ $event->date->format('F j, Y') }} at
                                            {{ $event->time->format('g:i A') }}</span>
                                    </div>

                                    <!-- Location -->
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-geo-alt fs-5 me-2 text-danger"></i>
                                        <span class="fw-medium">{{ $event->location }}</span>
                                    </div>

                                    <!-- Organizer -->
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-person-circle fs-5 me-2 text-success"></i>
                                        <span class="fw-medium">Organized by {{ $event->user->name }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Event Management (for event owner) -->
                            @auth
                                @if ($event->user_id === auth()->id())
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('events.edit', $event) }}" class="btn btn-outline-primary">
                                            <i class="bi bi-pencil me-1"></i>
                                            Edit Event
                                        </a>
                                        <form method="POST" action="{{ route('events.destroy', $event) }}"
                                            onsubmit="return confirm('Are you sure you want to delete this event?')"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger">
                                                <i class="bi bi-trash me-1"></i>
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            @endauth
                        </div>

                        <!-- Event Description -->
                        <div class="mb-5">
                            <h2 class="h3 fw-bold text-dark mb-3">
                                <i class="bi bi-info-circle me-2 text-info"></i>
                                About This Event
                            </h2>
                            <div class="bg-light rounded-3 p-4">
                                <p class="text-dark lh-lg mb-0" style="white-space: pre-line;">{{ $event->description }}</p>
                            </div>
                        </div>

                        <!-- Event Stats -->
                        <div class="row g-3 mb-4">
                            <div class="col-6 col-md-3">
                                <div class="card border-0 bg-primary bg-opacity-10 text-center h-100">
                                    <div class="card-body">
                                        <i class="bi bi-people fs-1 text-primary mb-2"></i>
                                        <div class="h4 fw-bold text-dark mb-1">{{ $event->capacity }}</div>
                                        <div class="small text-muted">Total Capacity</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="card border-0 bg-success bg-opacity-10 text-center h-100">
                                    <div class="card-body">
                                        <i class="bi bi-ticket-perforated fs-1 text-success mb-2"></i>
                                        <div class="h4 fw-bold text-success mb-1">{{ $event->available_tickets }}</div>
                                        <div class="small text-muted">Available</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="card border-0 bg-info bg-opacity-10 text-center h-100">
                                    <div class="card-body">
                                        <i class="bi bi-check-circle fs-1 text-info mb-2"></i>
                                        <div class="h4 fw-bold text-info mb-1">{{ $event->tickets()->count() }}</div>
                                        <div class="small text-muted">Sold</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="card border-0 bg-warning bg-opacity-10 text-center h-100">
                                    <div class="card-body">
                                        <i class="bi bi-currency-dollar fs-1 text-warning mb-2"></i>
                                        <div class="h4 fw-bold text-dark mb-1">{{ $event->formatted_price }}</div>
                                        <div class="small text-muted">Price</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> <!-- Ticket Purchase Section -->
                @auth
                    @if ($event->user_id !== auth()->id())
                        <div class="card shadow-lg border-0 bg-gradient"
                            style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            <div class="card-body p-4 p-md-5 text-white">
                                <div class="d-flex align-items-center mb-4">
                                    <i class="bi bi-ticket-perforated fs-2 me-3"></i>
                                    <h2 class="h3 fw-bold mb-0">Purchase Tickets</h2>
                                </div>

                                @if ($event->available_tickets > 0)
                                    <form method="POST" action="{{ route('tickets.purchase', $event) }}" id="purchaseForm">
                                        @csrf

                                        <div class="row g-4">
                                            <!-- Quantity Selection -->
                                            <div class="col-md-6">
                                                <label for="quantity" class="form-label fw-semibold">
                                                    <i class="bi bi-hash me-1"></i>
                                                    Number of Tickets
                                                </label>
                                                <select name="quantity" id="quantity" required
                                                    class="form-select form-select-lg">
                                                    @for ($i = 1; $i <= min(10, $event->available_tickets); $i++)
                                                        <option value="{{ $i }}">{{ $i }}
                                                            {{ $i === 1 ? 'ticket' : 'tickets' }}</option>
                                                    @endfor
                                                </select>
                                            </div>

                                            <!-- Total Price Display -->
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">
                                                    <i class="bi bi-calculator me-1"></i>
                                                    Total Price
                                                </label>
                                                <div
                                                    class="form-control form-control-lg bg-white bg-opacity-25 border-white border-opacity-50 text-white fw-bold fs-5">
                                                    <span id="totalPrice">{{ $event->formatted_price }}</span>
                                                </div>
                                            </div>
                                        </div>

                                        @if ($event->price > 0)
                                            <!-- Payment Method -->
                                            <div class="mt-4">
                                                <label class="form-label fw-semibold mb-3">
                                                    <i class="bi bi-credit-card me-1"></i>
                                                    Payment Method
                                                </label>

                                                <!-- Stripe Card Element -->
                                                <div class="card bg-white">
                                                    <div class="card-body">
                                                        <div id="card-element" class="mb-3">
                                                            <!-- Stripe Elements will create form elements here -->
                                                        </div>
                                                        <div id="card-errors" role="alert" class="text-danger small"></div>
                                                    </div>
                                                </div>

                                                <input type="hidden" name="payment_method" id="payment_method">
                                            </div>
                                        @endif

                                        <!-- Purchase Actions -->
                                        <div
                                            class="mt-4 d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                                            <div class="small text-white-50">
                                                <i class="bi bi-shield-check me-1"></i>
                                                By purchasing, you agree to our terms and conditions.
                                            </div>

                                            <button type="submit" id="purchaseButton"
                                                class="btn btn-light btn-lg px-5 fw-semibold">
                                                @if ($event->price == 0)
                                                    <i class="bi bi-gift me-2"></i>
                                                    Get Free Tickets
                                                @else
                                                    <i class="bi bi-cart-check me-2"></i>
                                                    Purchase Tickets
                                                @endif
                                            </button>
                                        </div>
                                    </form>
                                @else
                                    <div class="text-center py-5">
                                        <i class="bi bi-exclamation-triangle fs-1 mb-3 text-warning"></i>
                                        <div class="h4 fw-bold mb-2">Sold Out</div>
                                        <p class="mb-0 text-white-75">This event is currently sold out. Check back later for
                                            cancellations.</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif
                @else
                    <div class="card shadow-lg border-0 bg-light">
                        <div class="card-body p-4 p-md-5 text-center">
                            <i class="bi bi-person-plus fs-1 text-primary mb-4"></i>
                            <h3 class="h4 fw-bold text-dark mb-3">Want to purchase tickets?</h3>
                            <p class="text-muted mb-4">Please log in or create an account to purchase tickets for this event.
                            </p>
                            <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center">
                                <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-4">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>
                                    Log In
                                </a>
                                <a href="{{ route('register') }}" class="btn btn-outline-primary btn-lg px-4">
                                    <i class="bi bi-person-plus me-2"></i>
                                    Sign Up
                                </a>
                            </div>
                        </div>
                    </div>
                @endauth
            </div>
        </div>
    </div>
    @if ($event->price > 0)
        <!-- Stripe JavaScript -->
        <script src="https://js.stripe.com/v3/"></script>
        <script>
            // Create a Stripe client
            const stripe = Stripe('{{ config('services.stripe.key') }}');

            // Create an instance of Elements
            const elements = stripe.elements();

            // Create an instance of the card Element
            const cardElement = elements.create('card', {
                style: {
                    base: {
                        fontSize: '16px',
                        color: '#424770',
                        '::placeholder': {
                            color: '#aab7c4',
                        },
                    },
                },
            });

            // Add an instance of the card Element into the `card-element` div
            cardElement.mount('#card-element');

            // Handle real-time validation errors from the card Element
            cardElement.on('change', ({
                error
            }) => {
                const displayError = document.getElementById('card-errors');
                if (error) {
                    displayError.textContent = error.message;
                } else {
                    displayError.textContent = '';
                }
            });

            // Handle form submission
            const form = document.getElementById('purchaseForm');
            const purchaseButton = document.getElementById('purchaseButton');

            form.addEventListener('submit', async (event) => {
                event.preventDefault();

                purchaseButton.disabled = true;
                purchaseButton.innerHTML = '<i class="bi bi-arrow-repeat me-2"></i>Processing...';

                // Create payment method
                const {
                    error,
                    paymentMethod
                } = await stripe.createPaymentMethod({
                    type: 'card',
                    card: cardElement,
                });

                if (error) {
                    // Show error to customer
                    const displayError = document.getElementById('card-errors');
                    displayError.textContent = error.message;

                    purchaseButton.disabled = false;
                    purchaseButton.innerHTML = '<i class="bi bi-cart-check me-2"></i>Purchase Tickets';
                } else {
                    // Send paymentMethod.id to server
                    document.getElementById('payment_method').value = paymentMethod.id;
                    form.submit();
                }
            });
        </script>
    @endif

    <script>
        // Update total price when quantity changes
        document.getElementById('quantity').addEventListener('change', function() {
            const quantity = this.value;
            const price = {{ $event->price }};
            const total = quantity * price;

            document.getElementById('totalPrice').textContent = '$' + total.toFixed(2);
        });
    </script>
@endsection
