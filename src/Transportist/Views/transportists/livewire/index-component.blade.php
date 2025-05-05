<div class="p-4">
    <h2 class="text-xl font-bold mb-4">Lista de transportistas</h2>

    <table class="min-w-full bg-white border rounded shadow">
        <thead>
            <tr class="bg-gray-100">
                <th class="px-4 py-2">Cédula</th>
                <th class="px-4 py-2">Nombre</th>
                <th class="px-4 py-2">Celular</th>
                <th class="px-4 py-2">Vehículo</th>
                <th class="px-4 py-2">Placa</th>
                <th class="px-4 py-2">Destino</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transportistas as $t)
                <tr>
                    <td class="border px-4 py-2">{{ $t->cedula }}</td>
                    <td class="border px-4 py-2">{{ $t->nombre }}</td>
                    <td class="border px-4 py-2">{{ $t->celular }}</td>
                    <td class="border px-4 py-2">{{ $t->vehiculo }}</td>
                    <td class="border px-4 py-2">{{ $t->placa_vehiculo }}</td>
                    <td class="border px-4 py-2">{{ $t->destino }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>