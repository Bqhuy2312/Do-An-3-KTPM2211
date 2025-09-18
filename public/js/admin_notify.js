// Gán Pusher vào Echo
    window.Pusher = Pusher;

    window.Echo = new Echo({
        broadcaster: 'pusher',
        key: window.PUSHER_APP_KEY,
        cluster: window.PUSHER_APP_CLUSTER,
        forceTLS: true
    });

    let count = 0;

    window.Echo.channel('orders')
        .listen('.order.created', (data) => {
            count++;
            const badge = document.getElementById('notification-count');
            badge.textContent = count;
            badge.classList.remove('hidden');

            const list = document.getElementById('notification-list');

            const li = document.createElement('li');
            li.innerHTML = `
                <a href="/admin/orders/${data.order.id}">
                    <div><strong>${data.order.customer_name}</strong></div>
                    <div>${data.order.product_name} x${data.order.quantity}</div>
                    <div>Thời gian: ${data.order.created_at}</div>
                    <div style="color:red;font-weight:bold">${parseInt(data.order.total).toLocaleString()} đ</div>
                </a>
            `;

            list.prepend(li);
        });
// Toggle popup
document.getElementById("notification-btn").addEventListener("click", function (event) {
    event.stopPropagation(); // Ngăn chặn sự kiện lan ra ngoài
    document.getElementById("notification-popup").classList.toggle("hidden");
});

// Ẩn popup khi click ra ngoài
document.addEventListener("click", function () {
    document.getElementById("notification-popup").classList.add("hidden");
});