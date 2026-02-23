<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Añadir coche
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-xl mx-auto bg-white p-6 rounded shadow">

            <form method="POST" action="{{ route('my-cars.store') }}">
                @csrf

                <div class="mb-4">
                    <label class="block">Marca</label>
                    <input type="text" name="brand" class="w-full border rounded p-2">
                </div>

                <div class="mb-4">
                    <label class="block">Color</label>
                    <input type="text" name="color" class="w-full border rounded p-2">
                </div>

                <div class="mb-4">
                    <label class="block">Provincia</label>
                    <input type="text" name="province" class="w-full border rounded p-2">
                </div>

                <div class="mt-6">
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-black font-semibold py-3 px-4 rounded-lg transition duration-200 shadow-md hover:shadow-lg">
                        Guardar
                    </button>
                </div>

            </form>

        </div>
    </div>
</x-app-layout>
