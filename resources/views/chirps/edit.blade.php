<x-layout>
    <x-slot:title>
        Editar Chirp
    </x-slot:title>

    <div class="max-w-2xl mx-auto">
        <div class="flex items-center gap-3 mt-8">
            <span class="text-2xl drop-shadow-[0_0_8px_rgba(37,99,235,0.4)]">👻</span>
            <h1 class="text-3xl font-black uppercase italic tracking-tighter text-white">Editar Spook</h1>
        </div>

        <div class="card bg-[#0a0a0a] border border-white/10 rounded-none shadow-xl mt-8">
            <div class="card-body p-8">
                <form method="POST" action="/chirps/{{ $chirp->id }}">
                    @csrf
                    @method('PUT')

                    <div class="form-control w-full">
                        <label class="label py-1">
                            <span class="label-text text-[10px] font-black uppercase tracking-[0.2em] text-white/50">Mensagem original</span>
                        </label>
                        <textarea
                            name="message"
                            class="textarea bg-black border-white/10 rounded-none w-full focus:border-blue-600 focus:outline-none text-white resize-none transition-all @error('message') border-error @enderror"
                            rows="4"
                            maxlength="255"
                            required
                        >{{ old('message', $chirp->message) }}</textarea>

                        @error('message')
                            <div class="label">
                                <span class="label-text-alt text-error font-black uppercase italic text-[10px] mt-1">{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between mt-8">
                        <a href="/" class="btn btn-ghost btn-sm rounded-none text-[10px] font-black uppercase tracking-widest text-white/40 hover:text-white hover:bg-white/5">
                            Cancelar
                        </a>
                        
                        <button type="submit" class="btn bg-blue-600 hover:bg-blue-700 text-white border-none rounded-none px-8 uppercase text-xs font-black tracking-widest shadow-lg shadow-blue-900/20">
                            Atualizar Spook
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>