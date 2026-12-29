<div
    x-data="bookDemoModal()"
    x-init="init()"
    x-show="open"
    x-cloak
    @keydown.escape.window="open && closeModal()"
    @open-book-demo-modal.window="openModal()"
    class="fixed inset-0 z-50 overflow-y-auto transition-opacity duration-200"
    :class="open ? 'visible opacity-100' : 'invisible pointer-events-none opacity-0'"
    role="dialog"
    :aria-modal="open ? 'true' : 'false'"
    :aria-hidden="open ? 'false' : 'true'"
    aria-labelledby="demo-modal-headline"
>
    {{-- Backdrop --}}
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="closeModal()"
        class="fixed inset-0 bg-dark/70 backdrop-blur-md transition-opacity"
        aria-hidden="true"
    ></div>

    {{-- Modal Dialog Positioner --}}
    <div class="flex min-h-screen items-start justify-center p-3 text-center sm:items-center sm:p-6 lg:p-8">
        <div class="relative w-full max-w-[35rem] transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all my-4 sm:my-8">
            {{-- Modal Header --}}
            <div class="bg-gradient-to-br from-[#4caf50] via-[#388e3c] to-[#2e7d32] px-5 py-4 sm:px-6 sm:py-5 text-white relative overflow-hidden">
                <div class="absolute -top-12 -right-12 w-48 h-48 bg-white/20 rounded-full blur-2xl pointer-events-none" aria-hidden="true"></div>
                <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-emerald-300/30 rounded-full blur-xl pointer-events-none" aria-hidden="true"></div>
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full h-full bg-[radial-gradient(circle_at_center,rgba(255,255,255,0.08)_0%,transparent_70%)] pointer-events-none" aria-hidden="true"></div>

                <button
                    type="button"
                    @click.stop="closeModal()"
                    class="absolute top-5 right-5 inline-flex h-9 w-9 items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/25 focus:outline-none focus:ring-2 focus:ring-white/50 transition-colors cursor-pointer z-20"
                    aria-label="Close modal"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <div class="relative z-10 pr-12">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="inline-flex p-2.5 rounded-2xl bg-white/15 backdrop-blur-md text-white border border-white/20 shadow-xs shrink-0">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold tracking-wider uppercase bg-white/20 text-white border border-white/30 mb-0.5">
                                Live Walkthrough
                            </span>
                            <p id="demo-modal-headline" class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white font-display">
                                Schedule Your Demo
                            </p>
                        </div>
                    </div>
                    <p class="mt-2 text-xs sm:text-sm text-white/90 leading-relaxed max-w-lg">
                        Choose a date and time for your demo.
                    </p>
                </div>
            </div>

            <div class="relative bg-white">
                <div
                    x-show="!calendlyReady && !calendlyError"
                    x-cloak
                    class="absolute inset-0 z-10 flex flex-col items-center justify-center gap-3 bg-white"
                >
                    <svg class="h-8 w-8 animate-spin text-[#4caf50]" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                        <path class="opacity-90" d="M12 2a10 10 0 019.8 8" stroke="currentColor" stroke-width="3" stroke-linecap="round"></path>
                    </svg>
                    <p class="text-sm text-gray-500">Loading the scheduler…</p>
                </div>
                <div
                    x-ref="calendlyEmbed"
                    class="w-full bg-white"
                    style="min-width:320px;height:700px;"
                    aria-label="Schedule a demo"
                ></div>
                <p x-show="calendlyError" x-cloak class="px-6 pb-6 text-sm text-red-600 text-center" x-text="calendlyError"></p>
            </div>
        </div>
    </div>
</div>

<script>
function bookDemoModal() {
    return {
        open: false,
        calendlyUrl: @json(app(\App\Services\Calendly\CalendlySettings::class)->meetingUrl()),
        calendlyError: '',
        calendlyReady: false,
        mounting: false,
        mounted: false,
        completionToken: '',

        init() {
            this.bindBookingListener();
            if (!this.calendlyUrl) {
                this.calendlyReady = true;
                this.calendlyError = 'Scheduling is temporarily unavailable. Please try again later.';
            }
        },

        openModal() {
            this.open = true;
            document.body.style.overflow = 'hidden';
            this.fetchCompletionToken();
            if (!this.mounted) {
                this.mountCalendly();
            }
        },

        fetchCompletionToken() {
            const csrf = document.querySelector('meta[name="csrf-token"]');

            fetch(@json(route('book-demo.calendly-token')), {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf ? csrf.getAttribute('content') : '',
                },
            })
                .then((response) => response.json())
                .then((data) => {
                    if (data && data.success && data.token) {
                        this.completionToken = data.token;
                    }
                })
                .catch(() => {
                    this.completionToken = '';
                });
        },

        closeModal() {
            this.open = false;
            document.body.style.overflow = '';
        },

        loadCalendlyAssets() {
            if (window.Calendly) {
                return Promise.resolve();
            }

            if (!window.__bookDemoCalendlyAssets) {
                window.__bookDemoCalendlyAssets = new Promise((resolve, reject) => {
                    const cssHref = 'https://assets.calendly.com/assets/external/widget.css';
                    if (!document.querySelector('link[data-book-demo-calendly]')) {
                        const link = document.createElement('link');
                        link.rel = 'stylesheet';
                        link.href = cssHref;
                        link.setAttribute('data-book-demo-calendly', '1');
                        document.head.appendChild(link);
                    }

                    const script = document.createElement('script');
                    script.src = 'https://assets.calendly.com/assets/external/widget.js';
                    script.async = true;
                    script.onload = () => resolve();
                    script.onerror = () => {
                        window.__bookDemoCalendlyAssets = null;
                        reject(new Error('Calendly failed to load'));
                    };
                    document.body.appendChild(script);
                });
            }

            return window.__bookDemoCalendlyAssets;
        },

        mountCalendly() {
            if (this.mounted || this.mounting) {
                return;
            }

            this.mounting = true;
            this.calendlyError = '';
            this.calendlyReady = false;

            this.loadCalendlyAssets()
                .then(() => {
                    const parent = this.$refs.calendlyEmbed;
                    if (!parent || typeof window.Calendly === 'undefined' || !this.calendlyUrl) {
                        this.calendlyError = 'We could not load the scheduling calendar. Please try again in a moment.';
                        return;
                    }

                    parent.innerHTML = '';

                    const params = new URLSearchParams({
                        background_color: 'ffffff',
                        text_color: '111827',
                        primary_color: '4caf50',
                    });

                    window.Calendly.initInlineWidget({
                        url: this.calendlyUrl + '?' + params.toString(),
                        parentElement: parent,
                    });

                    const iframe = parent.querySelector('iframe');
                    if (iframe) {
                        iframe.addEventListener('load', () => {
                            this.calendlyReady = true;
                        }, { once: true });
                    } else {
                        this.calendlyReady = true;
                    }

                    this.mounted = true;
                })
                .catch(() => {
                    this.calendlyError = 'We could not load the scheduling calendar. Please try again in a moment.';
                })
                .finally(() => {
                    this.mounting = false;
                });
        },

        bindBookingListener() {
            window.addEventListener('message', (event) => this.captureBooking(event));
        },

        captureBooking(event) {
            if (event.origin !== 'https://calendly.com') {
                return;
            }

            const data = event.data || {};
            if (data.event !== 'calendly.event_scheduled') {
                return;
            }

            const inviteeUri = data.payload && data.payload.invitee && data.payload.invitee.uri;
            const eventUri = data.payload && data.payload.event && data.payload.event.uri;
            if (!inviteeUri || !eventUri) {
                return;
            }

            const token = document.querySelector('meta[name="csrf-token"]');

            fetch(@json(route('book-demo.calendly')), {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token ? token.getAttribute('content') : '',
                },
                body: JSON.stringify({
                    invitee_uri: inviteeUri,
                    event_uri: eventUri,
                    completion_token: this.completionToken || '',
                }),
            }).then((response) => {
                if (!response.ok) {
                    this.calendlyError = 'Your demo time is reserved. We could not save a copy of the details.';
                }
            }).catch(() => {
                this.calendlyError = 'Your demo time is reserved. We could not save a copy of the details.';
            });
        },
    };
}
</script>
