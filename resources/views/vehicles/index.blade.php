@extends('layouts.public')

@section('title', 'Catálogo de Veículos | CM Motors')

@section('hero')
    <div class="space-y-8">
        <div
            class="flex flex-col gap-6 rounded-2xl border border-slate-200 bg-white p-8 sm:flex-row sm:items-center sm:justify-between">
            <div class="space-y-3">
                <h1 class="text-3xl font-semibold text-slate-900 sm:text-4xl">
                    Escolha seu próximo carro com transparência e praticidade
                </h1>
                <p class="max-w-xl text-sm text-slate-500">
                    Todos os veículos são revisados, possuem histórico completo e estão prontos para transferência imediata.
                </p>
            </div>
            <div class="flex flex-wrap gap-4">
                <div class="page-stat">
                    <span class="page-stat__value">{{ number_format($vehicles->total(), 0, ',', '.') }}</span>
                    <span>veículos</span>
                </div>
                <div class="page-stat">
                    <span class="page-stat__value">{{ $vehicles->pluck('brand.name')->unique()->count() }}</span>
                    <span>marcas</span>
                </div>
                <div class="page-stat">
                    <span class="page-stat__value">{{ $vehicles->pluck('year')->max() }}</span>
                    <span>ano recente</span>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('content')
    <section id="estoque" class="page-section">
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($vehicles as $vehicle)
                <article class="page-card">

                    <a href="{{ route('vehicles.show', $vehicle) }}" class="page-card__media block">

                        <img src="{{ asset($vehicle->main_photo_url) }}" alt="Foto de {{ $vehicle->title }}" loading="lazy"
                            class="rounded-xl w-full h-48 object-cover">

                    </a>

                    <div class="page-card__body">
                        <div class="space-y-1">
                            <p class="text-[0.65rem] uppercase tracking-[0.3em] text-slate-500">
                                {{ $vehicle->brand->name }}
                            </p>
                            <h2 class="text-xl font-semibold text-slate-900">
                                <a href="{{ route('vehicles.show', $vehicle) }}">{{ $vehicle->title }}</a>
                            </h2>
                            <p class="text-sm text-slate-500">
                                {{ $vehicle->model->name }} | {{ $vehicle->color->name }}
                            </p>
                        </div>

                        <dl class="grid grid-cols-3 gap-4 text-xs uppercase tracking-[0.25em] text-slate-500 mt-2">
                            <div>
                                <dt class="text-[0.6rem] text-slate-400">Ano</dt>
                                <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $vehicle->year }}</dd>
                            </div>
                            <div>
                                <dt class="text-[0.6rem] text-slate-400">KM</dt>
                                <dd class="mt-1 text-sm font-semibold text-slate-900">
                                    {{ number_format($vehicle->mileage, 0, ',', '.') }}</dd>
                            </div>
                            <div>
                                <dt class="text-[0.6rem] text-slate-400">Valor</dt>
                                <dd class="mt-1 text-sm font-semibold text-indigo-600">R$
                                    {{ number_format($vehicle->price, 2, ',', '.') }}</dd>
                            </div>
                        </dl>


                        <p class="line-clamp-3 text-sm text-slate-500 mt-2">
                            {{ $vehicle->description }}
                        </p>
                    </div>

                    <a href="{{ route('vehicles.show', $vehicle) }}"
                        class="page-card__footer hover:bg-slate-100 transition cursor-pointer mt-2 inline-flex items-center justify-between px-3 py-2 rounded-lg bg-slate-50">
                        <span>Ver detalhes</span>
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </a>
                </article>
            @empty
                <div class="page-card col-span-full items-center justify-center px-8 py-16 text-center">
                    <h3 class="text-xl font-semibold text-slate-900">Nenhum veículo disponível no momento.</h3>
                    <p class="mt-2 text-sm text-slate-500">
                        Atualizamos o estoque frequentemente. Fale com a equipe para ser avisado das próximas oportunidades.
                    </p>
                    <div class="mt-4 flex justify-center">
                        <a href="mailto:contato@CM Motors.com" class="page-button--ghost">
                            Quero ser avisado
                        </a>
                    </div>
                </div>
            @endforelse
        </div>


        <div class="flex justify-center mt-6">
            {{ $vehicles->links('components.pagination.front') }}
        </div>
    </section>
@endsection
