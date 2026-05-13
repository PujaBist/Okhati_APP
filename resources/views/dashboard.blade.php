<script src="https://cdn.tailwindcss.com"></script>
<div class="text-center py-4">
    <h2 class="text-2xl font-bold">Dashboard</h2>
</div>
<hr class="bold grey-500 "></hr>



<div class=" mt-6 font-bold text-blue-300 text-4xl">
    <h2 >Welcome, {{ auth()->user()->name }}</h2>
    
</div>


<div class="fixed bottom-4 right-4">
    <form method="POST" action="/logout">
        @csrf
        <button class="bg-red-500 text-white px-4 py-2 rounded shadow">
            Logout
        </button>
    </form>
</div>