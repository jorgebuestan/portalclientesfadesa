@if($showDetailModal && $appointmentDetail)
    <div class="fixed inset-0 z-50 flex items-center justify-center">
        <div class="absolute inset-0 bg-black/50" wire:click="closeDetailModal"></div>

        <div class="relative w-full max-w-3xl mx-4 bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-200 dark:border-gray-800">
                <div>
                    <div class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                        Detalle del agendamiento #{{ $appointmentDetail->id }}
                    </div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">
                        Andén: {{ $appointmentDetail->platform?->name ?? '-' }} · Fecha: {{ $appointmentDetail->date ?? '-' }}
                    </div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">
                        Cliente: {{ $appointmentClientName ?? '-' }} {{ $appointmentClientLastname ?? '-' }} 
                    </div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">
                        Empresa: {{ $appointmentClientEmpresa ?? '-' }}
                    </div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">
                        Usuario: {{ $appointmentClientUsername ?? '-' }}
                    </div>
                </div>

                <button type="button" class="text-gray-500 hover:text-gray-800 dark:hover:text-gray-200"
                        wire:click="closeDetailModal">✕</button>
            </div>

            <div class="p-4 space-y-3 max-h-[60vh] overflow-auto">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div class="p-3 rounded border border-gray-200 dark:border-gray-800">
                        <div class="text-xs text-gray-500">Hora de Agendamiento</div>
                        <div class="font-medium">{{ $appointmentDetail->start_time ?? '-' }}</div>
                    </div>
                    <div class="p-3 rounded border border-gray-200 dark:border-gray-800">
                        <div class="text-xs text-gray-500">Fecha de registro del camión</div>
                        <div class="font-medium">{{ $appointmentDetail->transportist?->created_at ?? '-' }}</div>
                    </div> 
                </div>

                <div class="p-4 rounded border border-gray-200 dark:border-gray-800">
                    <div class="font-semibold mb-2">Datos de transporte</div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        <div>
                            <div class="text-xs text-gray-500">Código Transporte</div>
                            <div class="font-medium break-words">{{ $appointmentDetail->codigo ?? '-' }}</div>
                        </div>
                       {{-- Empresa transporte --}}
                        <div>
                            <div class="text-xs text-gray-500">Empresa de Transporte</div>
                            <div class="font-medium break-words">{{ $appointmentDetail->transportist?->transporte ?? '-' }}</div>
                        </div> 

                        {{-- Conductor --}}
                        <div>
                            <div class="text-xs text-gray-500">Nombre de Transportista</div>
                            <div class="font-medium break-words">{{ $appointmentDetail->transportist?->nombre ?? '-' }}</div>
                        </div>  

                        {{-- Cédula conductor --}}
                        <div>
                            <div class="text-xs text-gray-500">Cédula conductor</div>
                            <div class="font-medium break-words">{{ $appointmentDetail->transportist?->cedula ?? '-' }}</div>
                        </div>   

                        {{-- Placa --}}
                        <div>
                            <div class="text-xs text-gray-500">Placa Vehículo</div>
                            <div class="font-medium break-words">{{ $appointmentDetail->transportist?->placa_vehiculo ?? '-' }}</div>
                        </div>  

                        {{-- Placa --}}
                        <div>
                            <div class="text-xs text-gray-500">Teléfono Conductor</div>
                            <div class="font-medium break-words">{{ $appointmentDetail->transportist?->celular ?? '-' }}</div>
                        </div> 
                    </div>
                </div>

                <div class="p-4 rounded border border-gray-200 dark:border-gray-800">
                    <div class="font-semibold mb-2">Productos</div>

                    @php
                        $products = $appointmentDetail->products ?? [];
                        if (is_string($products)) {
                            $decoded = json_decode($products, true);
                            $products = is_array($decoded) ? $decoded : [];
                        }
                    @endphp

                    @if(empty($products))
                        <div class="text-sm text-gray-500">Sin productos registrados.</div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead>
                                    <tr class="text-left border-b border-gray-200 dark:border-gray-800">
                                        <th class="py-2 pr-3">SKU</th>
                                        <th class="py-2 pr-3">Producto</th>
                                        <th class="py-2 pr-3 text-right">Cantidad</th>
                                        <th class="py-2 pr-3">Unidad</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($products as $p)
                                        <tr class="border-b border-gray-100 dark:border-gray-800">
                                            <td class="py-2 pr-3 whitespace-nowrap">{{ $p['sku_customer'] ?? ($p['sku'] ?? '-') }}</td>
                                            <td class="py-2 pr-3 break-words">{{ $p['name'] ?? ($p['product'] ?? '-') }}</td>
                                            <td class="py-2 pr-3 text-right whitespace-nowrap">{{ $p['quantity'] ?? ($p['qty'] ?? '-') }}</td>
                                            <td class="py-2 pr-3 whitespace-nowrap">{{ $p['unit'] ?? '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

                <div class="p-4 rounded border border-gray-200 dark:border-gray-800">
                    <div class="font-semibold mb-2">Observaciones</div>
                    <div class="text-sm break-words">{{ $appointmentDetail->observations ?? '-' }}</div>
                </div>
            </div>

            <div class="flex justify-end gap-2 px-5 py-4 border-t border-gray-200 dark:border-gray-800">
                <button type="button"
                        class="px-4 py-2 rounded bg-gray-200 hover:bg-gray-300 dark:bg-gray-800 dark:hover:bg-gray-700"
                        wire:click="closeDetailModal">
                    Cerrar
                </button>
            </div>
        </div>
    </div>
@endif