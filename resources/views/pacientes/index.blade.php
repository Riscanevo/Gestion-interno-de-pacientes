    <x-app-layout>
        <x-slot name="header">
            <h2 class="font-semibold text-xl text-slate-800 leading-tight">
                Gestor Interno de Pacientes
            </h2>
        </x-slot>

        <div class="py-10">
            <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
                <div class="grid gap-6 md:grid-cols-2">
                    {{-- Tarjeta de acciones principales --}}
                    <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-slate-100">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold text-slate-800 mb-2">
                                Acciones rápidas
                            </h3>
                            <p class="text-sm text-slate-500 mb-4">
                                Selecciona una opción para gestionar la información de los pacientes
                                de la Clínica SaludTotal.
                            </p>

                            <div class="flex flex-wrap gap-3">
                                <a href="{{ route('pacientes.create') }}"
                                class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium
                                        bg-sky-600 text-white hover:bg-sky-700 transition">
                                    Registrar nuevo paciente
                                </a>

                                <a href="{{ route('pacientes.list') }}"
                                class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium
                                        bg-emerald-600 text-white hover:bg-emerald-700 transition">
                                    Ver todos los pacientes
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- Tarjeta informativa UX --}}
                    <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-slate-100">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold text-slate-800 mb-2">
                                Resumen del sistema
                            </h3>
                            <ul class="mt-3 space-y-2 text-sm text-slate-500">
                                <li>• CRUD completo de pacientes con persistencia en <code>pacientes.xml</code>.</li>
                                <li>• Arquitectura SOAP: Cliente Laravel → WSDL → Servidor PHP → XML.</li>
                                <li>• Pensado para uso interno por una recepcionista o archivista.</li>
                            </ul>
                            <p class="mt-4 text-xs text-slate-400">
                                Consejo UX: mantén la información del paciente siempre verificada antes de
                                guardar para evitar inconsistencias.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-app-layout>
