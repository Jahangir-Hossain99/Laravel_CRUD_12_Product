@if(session('success'))
    <div id="alert-success" class="bg-green-100 text-green-800 p-4 rounded mb-4">
        {{ session('success') }}
    </div>
    <script>
        setTimeout(function() {
            var el = document.getElementById('alert-success');
            if (el) el.style.display = 'none';
        }, 3000); // 3000ms = 3 seconds
    </script>
@endif
@if(session('error'))
    <div id="alert-error" class="bg-red-100 text-red-800 p-4 rounded mb-4">
        {{ session('error') }}
    </div>
    <script>
        setTimeout(function() {
            var el = document.getElementById('alert-error');
            if (el) el.style.display = 'none';
        }, 3000);
    </script>
@endif