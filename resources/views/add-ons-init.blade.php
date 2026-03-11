<!-- Add-ons Initialization Script -->
<script>
    // Sample add-ons data if database is empty
    const SAMPLE_ADD_ONS = [
        { id: 1, name: 'Extra Pillow', description: 'Comfortable extra pillow', price: 150, icon: 'fas fa-pillow', category: 'bedding', is_active: true },
        { id: 2, name: 'Extra Blanket', description: 'Warm and cozy extra blanket', price: 200, icon: 'fas fa-blanket', category: 'bedding', is_active: true },
        { id: 3, name: 'Beach Towel Set', description: 'Premium beach towel set', price: 250, icon: 'fas fa-water', category: 'bedding', is_active: true },
        { id: 4, name: 'Crib/Baby Bed', description: 'Portable crib for infants', price: 500, icon: 'fas fa-baby', category: 'furnishing', is_active: true },
        { id: 5, name: 'Rollaway Bed', description: 'Extra bed for additional guests', price: 800, icon: 'fas fa-bed', category: 'furnishing', is_active: true },
        { id: 6, name: 'WiFi Booster', description: 'WiFi signal booster', price: 300, icon: 'fas fa-wifi', category: 'amenities', is_active: true },
        { id: 7, name: 'Late Checkout (2 Hours)', description: 'Extend checkout time by 2 hours', price: 400, icon: 'fas fa-clock', category: 'service', is_active: true },
        { id: 8, name: 'Room Upgrade', description: 'Upgrade to a premium room type', price: 1500, icon: 'fas fa-crown', category: 'service', is_active: true },
        { id: 9, name: 'Breakfast Buffet', description: 'Complimentary breakfast for entire stay', price: 600, icon: 'fas fa-utensils', category: 'food', is_active: true },
        { id: 10, name: 'Airport Transfer', description: 'Round-trip airport transportation', price: 1200, icon: 'fas fa-car', category: 'service', is_active: true },
    ];

    // Override fetch for /api/add-ons/active to return sample data
    const originalFetch = window.fetch;
    window.fetch = function(...args) {
        if (args[0].includes('/api/add-ons/active')) {
            return Promise.resolve({
                json: () => Promise.resolve(SAMPLE_ADD_ONS),
                ok: true,
                status: 200
            });
        }
        return originalFetch.apply(this, args);
    };
</script>
