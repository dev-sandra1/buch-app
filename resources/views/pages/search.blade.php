<x-layouts::app :title="'Brook-iA'">
    <div class="mx-auto flex w-full max-w-3xl flex-col gap-6">
        <div class="rounded-xl border border-neutral-200 bg-white p-6 shadow-sm dark:border-neutral-700 dark:bg-neutral-900">
            <h1 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-100">Crea tu libro</h1>
            <p class="mt-1 text-sm text-neutral-600 dark:text-neutral-300">De que se tratara tu libro...</p>

            <form method="GET" action="{{ route('search') }}" class="mt-4 flex flex-col gap-3 sm:flex-row">
                <input
                    type="search"
                    name="q"
                    value="{{ $query }}"
                    placeholder="Escribe sobre tu cuento"
                    class="w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm text-neutral-900 shadow-sm focus:border-neutral-500 focus:outline-none focus:ring-2 focus:ring-neutral-200 dark:border-neutral-700 dark:bg-neutral-950 dark:text-neutral-100 dark:focus:border-neutral-500 dark:focus:ring-neutral-800"
                />
                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-lg bg-neutral-900 px-4 py-2 text-sm font-medium text-white hover:bg-neutral-800 focus:outline-none focus:ring-2 focus:ring-neutral-400 dark:bg-neutral-100 dark:text-neutral-900 dark:hover:bg-white"
                >
                    Buscar
                </button>
            </form>
        </div>

        <div class="rounded-xl border border-neutral-200 bg-white p-6 shadow-sm dark:border-neutral-700 dark:bg-neutral-900">
            <p class="text-sm text-neutral-600 dark:text-neutral-300">respuesta</p>
        </div>
    </div>
</x-layouts::app>
