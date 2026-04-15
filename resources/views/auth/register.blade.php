<x-layout>
    <x-slot:title>
        Criar Conta
    </x-slot:title>

    <div class="flex justify-center items-center py-10">
        <div class="card w-full max-w-md bg-[#0a0a0a] border border-white/10 rounded-none shadow-[0_0_50px_-12px_rgba(37,99,235,0.2)]">
            <div class="card-body p-12">
                <div class="text-center mb-10">
                    <span class="text-5xl drop-shadow-[0_0_15px_rgba(59,130,246,0.3)]">👻</span>
                    <h1 class="text-3xl font-black mt-6 uppercase italic tracking-tighter text-white font-sans">Criar Conta</h1>
                    <p class="text-[10px] uppercase text-blue-500 font-bold tracking-[0.3em] mt-2 italic">Novo Registro de Usuário</p>
                </div>

                <form method="POST" action="/register">
                    @csrf

                    <div class="form-control w-full mb-6">
                        <label class="label py-1">
                            <span class="label-text text-xs font-black uppercase tracking-widest text-white/70">Nome Completo</span>
                        </label>
                        <input type="text"
                               name="name"
                               placeholder="Seu nome"
                               value="{{ old('name') }}"
                               class="input input-bordered bg-black border-white/10 rounded-none w-full focus:border-blue-600 focus:outline-none text-white transition-all @error('name') border-error @enderror"
                               required
                               autofocus>
                        @error('name')
                            <span class="text-[10px] text-error mt-2 uppercase font-black italic">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-control w-full mb-6">
                        <label class="label py-1">
                            <span class="label-text text-xs font-black uppercase tracking-widest text-white/70">E-mail</span>
                        </label>
                        <input type="email"
                               name="email"
                               placeholder="email@exemplo.com"
                               value="{{ old('email') }}"
                               class="input input-bordered bg-black border-white/10 rounded-none w-full focus:border-blue-600 focus:outline-none text-white transition-all @error('email') border-error @enderror"
                               required>
                        @error('email')
                            <span class="text-[10px] text-error mt-2 uppercase font-black italic">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-control w-full mb-6">
                        <label class="label py-1">
                            <span class="label-text text-xs font-black uppercase tracking-widest text-white/70">Senha</span>
                        </label>
                        <input type="password"
                               name="password"
                               placeholder="••••••••"
                               class="input input-bordered bg-black border-white/10 rounded-none w-full focus:border-blue-600 focus:outline-none text-white transition-all @error('password') border-error @enderror"
                               required>
                        @error('password')
                            <span class="text-[10px] text-error mt-2 uppercase font-black italic">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-control w-full mb-6">
                        <label class="label py-1">
                            <span class="label-text text-xs font-black uppercase tracking-widest text-white/70">Confirmar Senha</span>
                        </label>
                        <input type="password"
                               name="password_confirmation"
                               placeholder="••••••••"
                               class="input input-bordered bg-black border-white/10 rounded-none w-full focus:border-blue-600 focus:outline-none text-white transition-all"
                               required>
                    </div>

                    <div class="form-control mt-10">
                        <button type="submit" class="btn bg-blue-600 hover:bg-blue-700 text-white border-none rounded-none py-4 h-auto text-sm font-black uppercase tracking-widest transition-all">
                            Finalizar Cadastro
                        </button>
                    </div>
                </form>

                <div class="divider before:bg-white/5 after:bg-white/5 my-10 text-[10px] text-white/20 uppercase font-black">ou</div>

                <p class="text-center text-xs font-bold text-white/40 uppercase">
                    Já possui uma conta? 
                    <a href="/login" class="text-blue-500 hover:text-blue-400 underline decoration-1 underline-offset-4 ml-1">Entrar</a>
                </p>
            </div>
        </div>
    </div>
</x-layout>