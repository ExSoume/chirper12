@props(['chirp'])

<div class="card bg-[#0a0a0a] border border-white/10 rounded-none shadow-sm hover:border-blue-600/30 transition-colors">
    <div class="card-body p-6">
        <div class="flex space-x-4">
            @if ($chirp->user)
                <div class="avatar">
                    <div class="size-12 rounded-none border border-white/10">
                        <img src="https://avatars.laravel.cloud/{{ urlencode($chirp->user->email) }}"
                             alt="{{ $chirp->user->name }}" />
                    </div>
                </div>
            @else
                <div class="avatar placeholder">
                    <div class="size-12 rounded-none border border-white/10 bg-zinc-900 text-white/20 flex items-center justify-center">
                        <span class="text-xs">👻</span>
                    </div>
                </div>
            @endif

            <div class="min-w-0 flex-1">
                <div class="flex justify-between items-start w-full">
                    <div class="flex flex-col">
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-black uppercase tracking-tight text-white">
                                {{ $chirp->user ? $chirp->user->name : 'Anônimo' }}
                            </span>
                            <span class="text-[10px] text-white/30 font-bold uppercase tracking-widest">
                                {{ $chirp->created_at->diffForHumans() }}
                            </span>
                        </div>
                        
                        @if ($chirp->updated_at->gt($chirp->created_at->addSeconds(5)))
                            <span class="text-[9px] text-blue-500 font-black uppercase tracking-tighter italic">
                                • editado
                            </span>
                        @endif
                    </div>

                    @can('update', $chirp)
                        <div class="flex gap-2">
                            <a href="/chirps/{{ $chirp->id }}/edit" class="btn btn-ghost btn-xs rounded-none text-[10px] font-black uppercase tracking-widest hover:bg-white/5">
                                Editar
                            </a>
                            <form method="POST" action="/chirps/{{ $chirp->id }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        onclick="return confirm('Deseja realmente excluir este Spook?')"
                                        class="btn btn-ghost btn-xs rounded-none text-[10px] font-black uppercase tracking-widest text-error/70 hover:text-error hover:bg-error/10">
                                    Excluir
                                </button>
                            </form>
                        </div>
                    @endcan
                </div>
                
                <p class="mt-3 text-white/80 text-sm leading-relaxed">
                    {{ $chirp->message }}
                </p>
            </div>
        </div>
    </div>
</div>