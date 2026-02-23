<x-app-layout>
    <x-slot name="header">
        Mis coches
    </x-slot>

    <div class="p-6">
        <a href="{{ route('my-cars.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">
            Añadir coche
        </a>

        <table class="mt-4 w-full border">
            @foreach ($cars as $car)
                <tr>
                    <td>{{ $car->brand }}</td>
                    <td>{{ $car->color }}</td>
                    <td>{{ $car->province }}</td>
                    <td>
                        <a href="{{ route('my-cars.edit', $car) }}"
                        class="bg-blue-500 text-green px-3 py-1 rounded">
                        Editar
                        </a>
                    </td>
                    <td>
    <form action="{{ route('my-cars.destroy', $car) }}" method="POST"
          onsubmit="return confirm('¿Seguro que quieres eliminar este coche?')">
        @csrf
        @method('DELETE')

        <button class="bg-red-600 text-white px-3 py-1 rounded">
            Eliminar
        </button>
    </form>
</td>
</tr>
@endforeach
</table>
</div>
</x-app-layout>
<style>
    table {
        border-collapse: collapse;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        background-color:white;
    }

    table thead {
        background-color: #f3f4f6;
    }

    table th {
        padding: 12px 16px;
        text-align: left;
        font-weight: 600;
        border-bottom: 2px solid #e5e7eb;
    }

    table td {
        padding: 12px 16px;
        border-bottom: 1px solid #e5e7eb;
    }

    table tr:hover {
        background-color: #565657;
    }
</style>