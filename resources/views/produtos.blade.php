@extends('_base')

@section('conteudo')
    <div style="max-width: 1100px; margin: 0 auto; padding: 10px 0;">

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 28px;">
            <span style="font-family: Arial, sans-serif; color: rgba(255,255,255,0.7); font-size: 0.9rem;">
                {{ $produtos->count() }} {{ $produtos->count() === 1 ? 'produto' : 'produtos' }} cadastrados
            </span>
            <a href="{{ route('create') }}" style="
                background-color: white;
                color: oklch(37.3% 0.034 259.733);
                padding: 10px 20px;
                border-radius: 8px;
                text-decoration: none;
                font-family: Arial, sans-serif;
                font-size: 0.9rem;
                font-weight: 700;
                letter-spacing: 0.03em;
                transition: opacity 0.2s;"
                onmouseover="this.style.opacity='0.85'"
                onmouseout="this.style.opacity='1'">
                + Adicionar produto
            </a>
        </div>

        @if(session('mensagem'))
            <div style="
                background: #d1fae5;
                color: #065f46;
                border-radius: 8px;
                padding: 12px 18px;
                margin-bottom: 20px;
                font-family: Arial, sans-serif;
                font-size: 0.92rem;">
                {{ session('mensagem') }}
            </div>
        @endif

        @if($produtos->isEmpty())
            <div style="text-align: center; padding: 60px 0; color: rgba(255,255,255,0.5); font-family: Arial, sans-serif;">
                Nenhum produto cadastrado ainda.
            </div>
        @else
            <div style="display: flex; flex-wrap: wrap; gap: 16px;">
                @foreach($produtos as $produto)
                    <div style="
                        background: white;
                        border-radius: 12px;
                        width: 260px;
                        box-shadow: 0 2px 12px rgba(0,0,0,0.13);
                        overflow: hidden;
                        display: flex;
                        flex-direction: column;">

                        {{-- Imagem --}}
                        @if ($produto['image'])
                            <img src="{{ asset('storage/'.$produto['image']) }}" alt="{{ $produto['name'] }}"
                                style="width: 100%; height: 160px; object-fit: cover;">
                        @else
                            <div style="
                                width: 100%; height: 160px;
                                background: oklch(92.9% 0.013 255.508);
                                display: flex; align-items: center; justify-content: center;
                                font-size: 2.5rem;">
                                📦
                            </div>
                        @endif

                        {{-- Corpo --}}
                        <div style="padding: 14px 16px; flex: 1; display: flex; flex-direction: column; gap: 6px;">
                            <div style="font-family: 'Trebuchet MS', Arial, sans-serif; font-size: 1rem; font-weight: 700; color: #1e293b;">
                                {{ $produto['name'] }}
                            </div>

                            @if($produto['price'])
                                <div style="font-family: Arial, sans-serif; font-size: 1.05rem; color: oklch(37.3% 0.034 259.733); font-weight: 700;">
                                    R$ {{ number_format($produto['price'], 2, ',', '.') }}
                                </div>
                            @endif

                            @if($produto['description'])
                                <div style="font-family: Arial, sans-serif; font-size: 0.83rem; color: #64748b; line-height: 1.4;">
                                    {{ Str::limit($produto['description'], 80) }}
                                </div>
                            @endif

                            <div style="font-family: Arial, sans-serif; font-size: 0.75rem; color: #94a3b8; margin-top: 4px;">
                                Criado {{ \Carbon\Carbon::parse($produto['created_at'])->diffForHumans() }}
                                @if ($produto['updated_at'] != $produto['created_at'])
                                    · Editado {{ \Carbon\Carbon::parse($produto['updated_at'])->diffForHumans() }}
                                @endif
                            </div>
                        </div>

                        {{-- Ações --}}
                        <div style="
                            display: flex;
                            border-top: 1px solid #f1f5f9;
                            font-family: Arial, sans-serif;
                            font-size: 0.85rem;">
                            <a href="{{ route('edit', $produto['id']) }}" style="
                                flex: 1; text-align: center; padding: 10px;
                                color: oklch(37.3% 0.034 259.733);
                                text-decoration: none; font-weight: 600;
                                border-right: 1px solid #f1f5f9;"
                                onmouseover="this.style.background='#f8fafc'"
                                onmouseout="this.style.background='transparent'">
                                ✏️ Editar
                            </a>
                            <form action="{{ route('delete', $produto['id']) }}" method="POST" style="flex: 1;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="
                                    width: 100%; padding: 10px;
                                    background: none; border: none;
                                    color: #ef4444; font-weight: 600;
                                    cursor: pointer; font-size: 0.85rem;"
                                    onmouseover="this.style.background='#fef2f2'"
                                    onmouseout="this.style.background='transparent'"
                                    onclick="return confirm('Excluir {{ addslashes($produto['name']) }}?')">
                                    🗑️ Excluir
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection