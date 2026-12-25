const LIQUID_COLORS = { Regular: '#6B3F1F', Almond: '#A67B50', Oat: '#B88F63' };
const CUP_SCALE = { Small: 0.85, Medium: 1, Large: 1.15 };


const poller = (initial, url, seconds, failMessage) => ({
    data: initial,
    error: '',
    timer: null,

    init() {
        this.timer = setInterval(() => this.refresh(), seconds * 1000);
    },

    async refresh() {
        try {
            const response = await fetch(url, { headers: { Accept: 'application/json' } });
            if (!response.ok) throw new Error('failed');
            this.data = await response.json();
            this.error = '';
        } catch (e) {
            this.error = failMessage;
        }
    },
});

export default function registerComponents(Alpine) {
   
    Alpine.data('heroSlider', (total) => ({
        i: 0,
        n: total,
        timer: null,
        init() {
            const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (this.n > 1 && !reduce) {
                this.timer = setInterval(() => {
                    this.i = (this.i + 1) % this.n;
                }, 7000);
            }
        },
        go(index) {
            this.i = index;
            clearInterval(this.timer);
        },
    }));


    Alpine.data('menuBrowser', (catalog) => ({
        catalog,
        byId: {},
        filter: 'all',
        query: '',

        init() {
            this.byId = Object.fromEntries(this.catalog.map((p) => [p.id, p]));
        },

        matches(p) {
            const q = this.query.trim().toLowerCase();
            const inCategory = this.filter === 'all' || p.category === this.filter;
            const inText =
                q === '' || p.name.toLowerCase().includes(q) || (p.description || '').toLowerCase().includes(q);
            return inCategory && inText;
        },

        visible(id) {
            const p = this.byId[id];
            return p ? this.matches(p) : false;
        },

        get count() {
            return this.catalog.filter((p) => this.matches(p)).length;
        },

        reset() {
            this.filter = 'all';
            this.query = '';
        },
    }));

    Alpine.data('tableBoard', (initial, url) =>
        poller(initial, url, 30, 'Live status is unavailable. Showing the last known view.'),
    );

   
    Alpine.data('orderBoard', (initial, url) => ({
        ...poller(initial, url, 15, 'Live orders are unavailable. Showing the last known view.'),
        icon(status) {
            return { pending: 'ph-clock', brewing: 'ph-coffee', ready: 'ph-check-circle' }[status] || 'ph-clock';
        },
    }));

   
    Alpine.data('adminOrders', (initial, urls) => ({
        board: initial,
        urls,
        columns: [
            { key: 'pending', label: 'Pending', icon: 'ph-clock', cta: 'Start brewing', empty: 'No pending orders.' },
            { key: 'brewing', label: 'Brewing', icon: 'ph-coffee', cta: 'Mark ready', empty: 'Nothing is brewing.' },
            { key: 'ready', label: 'Ready for pickup', icon: 'ph-check-circle', cta: 'Hand over', empty: 'No orders waiting at the counter.' },
        ],
        busyId: null,
        confirmId: null,
        error: '',
        timer: null,

        init() {
            this.timer = setInterval(() => this.refresh(), 10000);
        },

        async refresh() {
     
            if (this.busyId) return;

            try {
                const response = await fetch(this.urls.feed, { headers: { Accept: 'application/json' } });
                if (!response.ok) throw new Error('failed');
                this.board = await response.json();
                this.error = '';
            } catch (e) {
                this.error = 'Could not refresh the board. Showing the last known view.';
            }
        },

        async act(order, action) {
            this.busyId = order.id;
            this.error = '';

            try {
                const response = await fetch(this.urls[action].replace('__ID__', order.id), {
                    method: 'PATCH',
                    headers: {
                        Accept: 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                    },
                    
                    body: JSON.stringify({ from: order.status }),
                });

                const data = await response.json().catch(() => ({}));

                if (response.ok) {
                    this.board = data;
                } else {
                    this.error = data.message || 'Could not update the order.';
                    if (data.board) this.board = data.board;
                }
            } catch (e) {
                this.error = 'Could not update the order. Check your connection and try again.';
            } finally {
                this.busyId = null;
                this.confirmId = null;
            }
        },
    }));

    // Customer order tracking: admin button chaple nijei bodle jay
    Alpine.data('orderTracker', (initial, url) => ({
        state: initial,
        timer: null,
        steps: [
            { key: 'pending', label: 'Order received', hint: 'Waiting for the kitchen', icon: 'ph-receipt' },
            { key: 'brewing', label: 'Brewing', hint: 'Your drink is being made', icon: 'ph-coffee' },
            { key: 'ready', label: 'Ready', hint: 'Collect it at the counter', icon: 'ph-check-circle' },
            { key: 'completed', label: 'Collected', hint: 'Enjoy. Points are added', icon: 'ph-medal' },
        ],

        init() {
            this.timer = setInterval(() => this.refresh(), 8000);
        },

        get index() {
            return this.steps.findIndex((s) => s.key === this.state.status);
        },

        get finished() {
            return ['completed', 'cancelled'].includes(this.state.status);
        },

        async refresh() {
            try {
                const response = await fetch(url, { headers: { Accept: 'application/json' } });
                if (!response.ok) throw new Error('failed');
                this.state = await response.json();

                // Order sesh ar receipt toiri hole ar poll korar dorkar nei
                if (this.finished && this.state.receipt_ready) clearInterval(this.timer);
            } catch (e) {
                // Chup kore pore abar cheshta korbe
            }
        },
    }));

    // Table reservation form: din, somoy, guest bachle khali table dekhay
    Alpine.data('reservationForm', (config) => ({
        dates: config.dates,
        slots: config.slots,
        today: config.today,
        nowTime: config.nowTime,
        maxGuests: config.maxGuests,
        date: config.old.date || config.dates[0].value,
        start: config.old.start || '',
        guests: Number(config.old.guests || 2),
        tableId: config.old.table_id ? Number(config.old.table_id) : null,
        tables: [],
        loading: false,
        loaded: false,
        error: '',
        busy: false,
        seq: 0,

        init() {
            this.pruneSlot();
            this.refresh();

            this.$watch('date', () => {
                this.pruneSlot();
                this.refresh();
            });
            this.$watch('start', () => this.refresh());
            this.$watch('guests', () => this.refresh());
        },

        // Aj-er jonno ager somoy-er slot bachai kora jabe na
        slotPast(slot) {
            return this.date === this.today && slot.start <= this.nowTime;
        },

        pruneSlot() {
            const current = this.slots.find((s) => s.start === this.start);
            if (current && this.slotPast(current)) this.start = '';
        },

        get dateLabel() {
            return this.dates.find((d) => d.value === this.date)?.label ?? '';
        },

        get slotLabel() {
            return this.slots.find((s) => s.start === this.start)?.label ?? '';
        },

        get tableName() {
            return this.tables.find((t) => t.id === this.tableId)?.name ?? '';
        },

        async refresh() {
            // Pichone aager uttor ashle shei-ta fele dibo
            const run = ++this.seq;
            this.error = '';

            if (!this.start) {
                this.tables = [];
                this.loaded = false;
                this.loading = false;
                return;
            }

            this.loading = true;

            const params = new URLSearchParams({ date: this.date, start: this.start, guests: this.guests });

            try {
                const response = await fetch(`${config.url}?${params}`, { headers: { Accept: 'application/json' } });
                if (!response.ok) throw new Error('failed');
                const data = await response.json();

                if (run !== this.seq) return;

                this.tables = data.tables;
                if (!this.tables.some((t) => t.id === this.tableId)) this.tableId = null;
                this.loaded = true;
            } catch (e) {
                if (run === this.seq) this.error = 'Could not check which tables are free. Please try again.';
            } finally {
                if (run === this.seq) this.loading = false;
            }
        },
    }));

    // Coffee customizer
    Alpine.data('customizer', (products, options) => ({
        products,
        options,
        groups: [
            { type: 'size', label: 'Size' },
            { type: 'milk', label: 'Milk type' },
            { type: 'sugar', label: 'Sugar level' },
        ],
        open: false,
        product: null,
        selected: { size: null, milk: null, sugar: null },
        qty: 1,
        adding: false,
        error: '',

        money(value) {
            return Alpine.store('cart').money(value);
        },

        openFor(id) {
            const product = this.products.find((p) => p.id === id);
            if (!product) return;

            this.product = product;
            for (const type of Object.keys(this.selected)) {
                const list = this.options[type] || [];
                this.selected[type] = (list.find((o) => o.is_default) || list[0] || {}).id ?? null;
            }
            this.qty = 1;
            this.error = '';
            this.open = true;
            document.body.classList.add('overflow-hidden');
        },

        close() {
            if (!this.open) return;
            this.open = false;
            document.body.classList.remove('overflow-hidden');
        },

        select(type, id) {
            this.selected[type] = id;
        },

        isSelected(type, id) {
            return this.selected[type] === id;
        },

        current(type) {
            return (this.options[type] || []).find((o) => o.id === this.selected[type]) || null;
        },

        get unitPrice() {
            if (!this.product) return 0;
            const size = Number(this.current('size')?.price_modifier || 0);
            const milk = Number(this.current('milk')?.price_modifier || 0);
            return this.product.price + size + milk;
        },

        get total() {
            return this.unitPrice * this.qty;
        },

        get cupScale() {
            return CUP_SCALE[this.current('size')?.name] ?? 1;
        },

        get liquidColor() {
            return LIQUID_COLORS[this.current('milk')?.name] ?? '#6B3F1F';
        },

        get cubes() {
            const list = this.options.sugar || [];
            const index = list.findIndex((o) => o.id === this.selected.sugar);
            return Array.from({ length: Math.max(0, index) }, (_, n) => n);
        },

        async add() {
            this.adding = true;
            this.error = '';
            try {
                await Alpine.store('cart').add({
                    product_id: this.product.id,
                    size_id: this.selected.size,
                    milk_id: this.selected.milk,
                    sugar_id: this.selected.sugar,
                    quantity: this.qty,
                });
                const name = this.product.name;
                this.close();
                Alpine.store('toast').show(`${name} added to your cart`);
            } catch (e) {
                this.error = e.message;
            } finally {
                this.adding = false;
            }
        },
    }));
}