<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>
        .: Monitoring Real Time :.
    </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
    <meta name="theme-color" content="#0d6efd" />
    <style>
        html,
        body {
            margin: 0;
            padding: 0;
            height: 100%;
            background-color: #f8f9fa;
            font-family: Arial, Helvetica, sans-serif;
        }

        .app-wrapper {
            max-width: 430px;
            margin: 0 auto;
            background-color: #fff;
            height: 100vh;
            display: flex;
            flex-direction: column;
            box-shadow: 0 0 12px rgba(0, 0, 0, 0.05);
        }

        .app-header {
            background-color: #0d6efd;
            color: white;
            padding-top: 10px;
            padding-bottom: 10px;
            text-align: center;
        }

        .app-content {
            flex: 1;
            overflow-y: auto;
            padding: 1rem;
        }

        .bottom-nav {
            display: flex;
            justify-content: space-around;
            padding: 0.5rem 0;
            background-color: #ffffff;
            border-top: 1px solid #dee2e6;
        }

        .bottom-nav a {
            flex-grow: 1;
            text-align: center;
            text-decoration: none;
            color: #6c757d;
            font-size: 0.85rem;
        }

        .bottom-nav a.active {
            color: #0d6efd;
            font-weight: bold;
        }

        .bottom-nav i {
            font-size: 1.2rem;
            display: block;
        }

        button {
            font-size: 1rem;
        }
    </style>

    <script src="https://js.pusher.com/7.2/pusher.min.js"></script>

    <script>
        Pusher.logToConsole = true;

        var pusher = new Pusher("{{ config('broadcasting.connections.pusher.key') }}", {
            cluster: "{{ config('broadcasting.connections.pusher.options.cluster') }}",
            forceTLS: true
        });

        var channel = pusher.subscribe('notifikasi-channel');
    </script>

    @yield("css")
</head>

<body>

    <div class="app-wrapper">

        <!-- Header -->
        <div class="app-header">
            <h5>
                Monitoring
                <i>Real Time</i>
            </h5>
        </div>

        <!-- Main Content -->
        <div class="app-content">
            @yield("pwa_content")
        </div>

        @yield("navigation")

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('/service-worker.js')
      .then(reg => console.log("Service Worker registered!", reg))
      .catch(err => console.error("Service Worker failed:", err));
  }
    </script>

    @yield("js")

</body>

</html>
