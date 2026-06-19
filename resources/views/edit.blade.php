@extends('_base')

@section('conteudo')
    <div style="min-height: 80vh; display: flex; align-items: center; justify-content: center;">
        <div style="
            background-color: #ffffff; border-radius: 16px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.10);
            padding: 40px 36px; width: 100%; max-width: 420px;">

            <h2 style="
                font-family: 'Trebuchet MS', Arial, sans-serif;
                font-size: 1.3rem; font-weight: 700;
                color: oklch(37.3% 0.034 259.733);
                margin: 0 0 28px 0;">
                Editar produto
            </h2>

            <form action="{{ route('update', $produto['id']) }}" method="POST" enctype="multipart/form-data"
                style="display: flex; flex-direction: column; gap: 18px;">
                @csrf
                @method('PUT')

                <div style="display: flex; flex-direction: column; gap: 5px;">
                    <label style="font-family: Arial, sans-serif; font-size: 0.78rem; font-weight: 600; color: #555; text-transform: uppercase; letter-spacing: 0.06em;">Nome</label>
                    <input type="text" name="name" value="{{ $produto['name'] }}"
                        style="padding: 10px 13px; border-radius: 8px; border: 1.5px solid #d1d5db; font-size: 0.97rem; outline: none;"
                        onfocus="this.style.borderColor='oklch(37.3% 0.034 259.733)'"
                        onblur="this.style.borderColor='#d1d5db'">
                </div>

                <div style="display: flex; flex-direction: column; gap: 5px;">
                    <label style="font-family: Arial, sans-serif; font-size: 0.78rem; font-weight: 600; color: #555; text-transform: uppercase; letter-spacing: 0.06em;">Preço (R$)</label>
                    <input type="number" step="0.01" name="price" value="{{ $produto['price'] }}"
                        style="padding: 10px 13px; border-radius: 8px; border: 1.5px solid #d1d5db; font-size: 0.97rem; outline: none;"
                        onfocus="this.style.borderColor='oklch(37.3% 0.034 259.733)'"
                        onblur="this.style.borderColor='#d1d5db'">
                </div>

                <div style="display: flex; flex-direction: column; gap: 5px;">
                    <label style="font-family: Arial, sans-serif; font-size: 0.78rem; font-weight: 600; color: #555; text-transform: uppercase; letter-spacing: 0.06em;">Descrição</label>
                    <textarea name="description" rows="3"
                        style="padding: 10px 13px; border-radius: 8px; border: 1.5px solid #d1d5db; font-size: 0.97rem; outline: none; resize: vertical; font-family: Arial, sans-serif;"
                        onfocus="this.style.borderColor='oklch(37.3% 0.034 259.733)'"
                        onblur="this.style.borderColor='#d1d5db'">{{ $produto['description'] }}</textarea>
                </div>

                <div style="display: flex; flex-direction: column; gap: 5px;">
                    <label style="font-family: Arial, sans-serif; font-size: 0.78rem; font-weight: 600; color: #555; text-transform: uppercase; letter-spacing: 0.06em;">Imagem</label>
                    @if($produto['image'])
                        <img src="{{ asset('storage/'.$produto['image']) }}" style="width: 100%; border-radius: 8px; margin-bottom: 6px; max-height: 140px; object-fit: cover;">
                    @endif
                    <input type="file" name="image" accept="image/*"
                        style="padding: 8px 13px; border-radius: 8px; border: 1.5px dashed #d1d5db; font-size: 0.9rem; background: #f9fafb; cursor: pointer;">
                </div>

                <div style="display: flex; gap: 10px; margin-top: 6px;">
                    <a href="{{ route('produtos') }}" style="
                        flex: 1; text-align: center; padding: 11px; border-radius: 8px;
                        border: 1.5px solid #d1d5db; font-family: Arial, sans-serif;
                        font-size: 0.95rem; color: #555; text-decoration: none;"
                        onmouseover="this.style.background='#f3f4f6'"
                        onmouseout="this.style.background='transparent'">
                        Cancelar
                    </a>
                    <button type="submit" style="
                        flex: 1; padding: 11px; border-radius: 8px; border: none;
                        background-color: oklch(37.3% 0.034 259.733);
                        color: white; font-family: Arial, sans-serif;
                        font-size: 0.95rem; font-weight: 600; cursor: pointer;"
                        onmouseover="this.style.opacity='0.85'"
                        onmouseout="this.style.opacity='1'">
                        Salvar alterações
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection