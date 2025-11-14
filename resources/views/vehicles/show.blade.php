@extends('layouts.public')

@section('title', $vehicle->title . ' | CM Motors')

@section('hero')
    <div class="grid gap-10 lg:grid-cols-[1.3fr,1fr] lg:items-center">
        <div class="space-y-6">
            <span class="page-pill">Veiculo em destaque</span>
            <h1 class="text-3xl font-semibold text-slate-900 sm:text-4xl">
                {{ $vehicle->title }}
            </h1>
            <p class="text-sm text-slate-500">
                {{ $vehicle->brand->name }} | {{ $vehicle->model->name }} | {{ $vehicle->year }} |
                {{ $vehicle->color->name }}
            </p>

            <div class="flex flex-wrap gap-4">
                <div class="page-stat">
                    <span class="page-stat__value">{{ $vehicle->year }}</span>
                    <span>Ano</span>
                </div>
                <div class="page-stat">
                    <span class="page-stat__value">{{ number_format($vehicle->mileage, 0, ',', '.') }}</span>
                    <span>Quilometragem</span>
                </div>
                <div class="page-stat">
                    <span class="page-stat__value text-indigo-600">R$
                        {{ number_format($vehicle->price, 2, ',', '.') }}</span>
                    <span>Valor</span>
                </div>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('home') }}#estoque" class="page-button--ghost">
                    Voltar ao catalogo
                </a>
            </div>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <img src="{{ asset($vehicle->main_photo_url) }}" alt="Foto principal do veiculo {{ $vehicle->title }}"
                class="h-full w-full object-cover">
        </div>
    </div>
@endsection

@section('content')
    <div class="grid gap-8 lg:grid-cols-[1.6fr,1fr]">
        <section class="space-y-8">
            @if ($vehicle->photos->count() > 1)
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($vehicle->photos->where('is_primary', false) as $photo)
                        <img src="{{ asset($photo->url) }}" alt="Foto adicional do veiculo {{ $vehicle->title }}"
                            class="h-40 w-full rounded-xl border border-slate-200 object-cover">
                    @endforeach
                </div>
            @endif

            <article class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
                <h2 class="text-xl font-semibold text-slate-900">Detalhes completos</h2>
                <p class="mt-4 whitespace-pre-line text-sm leading-7 text-slate-600">
                    {{ $vehicle->description }}
                </p>
            </article>

        </section>

        <aside class="space-y-6">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="text-lg font-semibold text-slate-900">Resumo tecnico</h3>
                <dl class="mt-4 space-y-3 text-sm text-slate-600">
                    <div class="flex justify-between">
                        <dt>Marca</dt>
                        <dd class="font-semibold text-slate-900">{{ $vehicle->brand->name }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt>Modelo</dt>
                        <dd class="font-semibold text-slate-900">{{ $vehicle->model->name }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt>Cor</dt>
                        <dd class="font-semibold text-slate-900">{{ $vehicle->color->name }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt>Ano</dt>
                        <dd class="font-semibold text-slate-900">{{ $vehicle->year }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt>Quilometragem</dt>
                        <dd class="font-semibold text-slate-900">{{ number_format($vehicle->mileage, 0, ',', '.') }} km
                        </dd>
                    </div>
                </dl>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="text-lg font-semibold text-slate-900">Fale com a equipe</h3>
                <p class="mt-2 text-sm text-slate-600">
                    Agende test-drive, tire duvidas ou solicite uma avaliacao do seu usado para troca.
                </p>
                <ul class="mt-4 space-y-2 text-sm text-slate-600">
                    <li><strong class="text-slate-900">Telefone:</strong> (14) 95457-9284</li>
                    <li><strong class="text-slate-900">WhatsApp:</strong> (14) 98565-2031</li>
                </ul>
            </div>
        </aside>
    </div>

@endsection
