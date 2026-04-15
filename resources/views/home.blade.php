<x-layout>
    <x-slot:title>
        Início
    </x-slot:title>

    <div class="max-w-2xl mx-auto">
        <div class="flex items-center gap-3 mt-8">
            <span class="text-2xl drop-shadow-[0_0_8px_rgba(37,99,235,0.4)]"></span>
            <h1 class="text-3xl font-black uppercase italic tracking-tighter text-white">Últimos Spooks</h1>
        </div>

        <div class="card bg-[#0a0a0a] border border-white/10 rounded-none shadow-xl mt-8">
            <div class="card-body p-6">
                <form method="POST" action="/chirps">
                    @csrf
                    <div class="form-control w-full">
                        <textarea
                            name="message"
                            placeholder="O que está acontecendo?"
                            class="textarea bg-black border-white/10 rounded-none w-full focus:border-blue-600 focus:outline-none text-white resize-none transition-all @error('message') border-error @enderror"
                            rows="4"
                            maxlength="255"
                            required
                        >{{ old('message') }}</textarea>

                        @error('message')
                            <div class="label">
                                <span class="label-text-alt text-error font-black uppercase italic text-[10px] mt-1">{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <div class="mt-4 flex items-center justify-end">
                        <button type="submit" class="btn bg-blue-600 hover:bg-blue-700 text-white border-none rounded-none px-8 uppercase text-xs font-black tracking-widest shadow-lg">
                            Spook
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="space-y-6 mt-12">
            @forelse ($chirps as $chirp)
                <x-chirp :chirp="$chirp" />
            @empty
                <div class="hero py-20 border border-dashed border-white/10">
                    <div class="hero-content text-center">
                        <div>
                            <span class="text-5xl opacity-20 block mb-4">👻</span>
                            <p class="text-white/40 uppercase font-black tracking-[0.2em] text-xs">Nenhum spook por aqui ainda. Seja o primeiro!</p>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</x-layout>