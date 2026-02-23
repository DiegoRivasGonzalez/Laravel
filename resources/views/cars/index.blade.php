<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Coches disponibles
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <table class="min-w-full border">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border px-4 py-2">Marca</th>
                            <th class="border px-4 py-2">Color</th>
                            <th class="border px-4 py-2">Provincia</th>
                            <th class="border px-4 py-2">Propietario</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cars as $car)
                            <tr>
                                <td class="border px-4 py-2">{{ $car->brand }}</td>
                                <td class="border px-4 py-2">{{ $car->color }}</td>
                                <td class="border px-4 py-2">{{ $car->province }}</td>
                                <td class="border px-4 py-2">{{ $car->user->name }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>
