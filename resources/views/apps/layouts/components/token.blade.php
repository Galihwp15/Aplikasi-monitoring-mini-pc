<script src="https://www.gstatic.com/firebasejs/9.6.10/firebase-app-compat.js"></script>
<script src="https://www.gstatic.com/firebasejs/9.6.10/firebase-messaging-compat.js"></script>

<script>
    const firebaseConfig = {
        apiKey: "AIzaSyDRNSmkLiz9DufDpQKWYnQy_4iU1TTXR50",
        authDomain: "iot-monitoring-163bf.firebaseapp.com",
        projectId: "iot-monitoring-163bf",
        storageBucket: "iot-monitoring-163bf.appspot.com",
        messagingSenderId: "278263405019",
        appId: "1:278263405019:web:7c3e224ac3c56321936ffe",
        measurementId: "G-153JDKP2QX"
    };

    firebase.initializeApp(firebaseConfig);
    const messaging = firebase.messaging();

    navigator.serviceWorker.register("/firebase-messaging-sw.js").then((registration) => {
        messaging.getToken({
            vapidKey: "BFT9Fj57myhDZFGnAO_02ApT2xRlcW_vL8qlF6thelEbW1Y3jHOHBq66J9AHxx6WtLENgIuwEt_FpvTLyKNjg8Y",
            serviceWorkerRegistration: registration
        }).then((token) => {
            console.log("FCM Token:", token);
            // Kirim token ke server Laravel
            fetch("{{ secure_asset('/save-token') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ token: token })
            });
        }).catch((err) => {
            console.error("Gagal ambil token:", err);
        });
    });

    messaging.onMessage((payload) => {
        console.log('Pesan masuk (foreground): ', payload);
        const { title, body } = payload.notification;
        new Notification(title, { body });
    });
</script>
