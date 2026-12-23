const csrf = () => document.querySelector('meta[name="csrf-token"]')?.content ?? '';

async function api(url, method = 'GET', body = null) {
    const response = await fetch(url, {
        method,
        headers: {
            Accept: 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrf(),
            'X-Requested-With': 'XMLHttpRequest',
        },
        body: body ? JSON.stringify(body) : undefined,
    });

    const data = await response.json().catch(() => ({}));

    if (!response.ok) {
        throw new Error(data.message || 'Something went wrong. Please try again.');
    }

    return data;
}

export default function registerCart(Alpine) {
    // Chhoto notification (cart-e jinish add hole)
    Alpine.store('toast', {
        message: '',
        visible: false,
        timer: null,

        show(message) {
            this.message = message;
            this.visible = true;
            clearTimeout(this.timer);
            this.timer = setTimeout(() => this.hide(), 4000);
        },

        hide() {
            this.visible = false;
        },
    });

    Alpine.store('cart', {
        isOpen: false,
        ready: false,
        busy: false,
        bumped: false,
        items: [],
        subtotal: 0,
        count: 0,
        error: '',

        get hasSoldOut() {
            return this.items.some((i) => i.sold_out);
        },

        init() {
            this.refresh();
        },

        money(value) {
            return '৳' + Number(value || 0).toLocaleString('en-US', { maximumFractionDigits: 0 });
        },

        show() {
            this.isOpen = true;
            document.body.classList.add('overflow-hidden');
        },

        hide() {
            this.isOpen = false;
            document.body.classList.remove('overflow-hidden');
        },

        apply(data) {
            const increased = this.ready && data.count > this.count;
            this.items = data.items;
            this.subtotal = data.subtotal;
            this.count = data.count;
            this.ready = true;

            if (increased) {
                this.bumped = true;
                setTimeout(() => (this.bumped = false), 600);
            }
        },

        async refresh() {
            try {
                this.apply(await api('/cart'));
            } catch (e) {
                this.error = e.message;
                this.ready = true;
            }
        },

        async add(payload) {
            this.busy = true;
            this.error = '';
            try {
                this.apply(await api('/cart/items', 'POST', payload));
            } finally {
                this.busy = false;
            }
        },

        async quickAdd(productId, name = 'Item') {
            try {
                await this.add({ product_id: productId, quantity: 1 });
                Alpine.store('toast').show(`${name} added to your cart`);
            } catch (e) {
                this.error = e.message;
                this.show();
            }
        },

        async setQty(key, quantity) {
            this.busy = true;
            this.error = '';
            try {
                this.apply(await api(`/cart/items/${key}`, 'PATCH', { quantity }));
            } catch (e) {
                this.error = e.message;
            } finally {
                this.busy = false;
            }
        },

        async remove(key) {
            this.busy = true;
            this.error = '';
            try {
                this.apply(await api(`/cart/items/${key}`, 'DELETE'));
            } catch (e) {
                this.error = e.message;
            } finally {
                this.busy = false;
            }
        },
    });
}
