@extends('_base')

@section('conteudo')
    <div style="
        min-height: 80vh;
        display: flex;
        align-items: center;
        justify-content: center;
    ">
        <div style="
            background-color: #ffffff;
            border-radius: 16px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.10);
            padding: 40px 36px;
            width: 100%;
            max-width: 420px;
        ">
            <h2 style="
                font-family: 'Trebuchet MS', Arial, sans-serif;
                font-size: 1.3rem;
                font-weight: 700;
                color: oklch(37.3% 0.034 259.733);
                margin: 0 0 28px 0;
                letter-spacing: 0.01em;
            ">Novo produto</h2>

            <form action="{{ route('store') }}" method="POST" enctype="multipart/form-data"
                style="display: flex; flex-direction: column; gap: 18px;">
                @csrf

                <div style="display: flex; flex-direction: column; gap: 5px;">
                    <label for="name" style="font-family: Arial, sans-serif; font-size: 0.78rem; font-weight: 600; color: #555; text-transform: uppercase; letter-spacing: 0.06em;">Nome</label>
                    <input type="text" name="name" id="name" placeholder="Ex: Camiseta azul"
                        style="padding: 10px 13px; border-radius: 8px; border: 1.5px solid #d1d5db; font-size: 0.97rem; outline: none; transition: border 0.2s;"
                        onfocus="this.style.borderColor='oklch(37.3% 0.034 259.733)'"
                        onblur="this.style.borderColor='#d1d5db'">
                </div>

                <div style="display: flex; flex-direction: column; gap: 5px;">
                    <label for="price" style="font-family: Arial, sans-serif; font-size: 0.78rem; font-weight: 600; color: #555; text-transform: uppercase; letter-spacing: 0.06em;">Preço (R$)</label>
                    <input type="number" step="0.01" name="price" id="price" placeholder="0,00"
                        style="padding: 10px 13px; border-radius: 8px; border: 1.5px solid #d1d5db; font-size: 0.97rem; outline: none; transition: border 0.2s;"
                        onfocus="this.style.borderColor='oklch(37.3% 0.034 259.733)'"
                        onblur="this.style.borderColor='#d1d5db'">
                </div>

                <div style="display: flex; flex-direction: column; gap: 5px;">
                    <label for="description" style="font-family: Arial, sans-serif; font-size: 0.78rem; font-weight: 600; color: #555; text-transform: uppercase; letter-spacing: 0.06em;">Descrição</label>
                    <textarea name="description" id="description" rows="3" placeholder="Descreva o produto..."
                        style="padding: 10px 13px; border-radius: 8px; border: 1.5px solid #d1d5db; font-size: 0.97rem; outline: none; resize: vertical; transition: border 0.2s; font-family: Arial, sans-serif;"
                        onfocus="this.style.borderColor='oklch(37.3% 0.034 259.733)'"
                        onblur="this.style.borderColor='#d1d5db'"></textarea>
                </div>

                <div style="display: flex; flex-direction: column; gap: 5px;">
                    <label for="image" style="font-family: Arial, sans-serif; font-size: 0.78rem; font-weight: 600; color: #555; text-transform: uppercase; letter-spacing: 0.06em;">Imagem</label>
                    <input type="file" name="image" id="image" accept="image/*"
                        style="padding: 8px 13px; border-radius: 8px; border: 1.5px dashed #d1d5db; font-size: 0.9rem; background: #f9fafb; cursor: pointer;">
                </div>

                <div style="display: flex; gap: 10px; margin-top: 6px;">
                    <a href="{{ route('produtos') }}"
                        style="flex: 1; text-align: center; padding: 11px; border-radius: 8px; border: 1.5px solid #d1d5db; font-family: Arial, sans-serif; font-size: 0.95rem; color: #555; text-decoration: none; transition: background 0.2s;"
                        onmouseover="this.style.background='#f3f4f6'"
                        onmouseout="this.style.background='transparent'">
                        Cancelar
                    </a>
                    <button type="submit"
                        style="flex: 1; padding: 11px; border-radius: 8px; border: none; background-color: oklch(37.3% 0.034 259.733); color: white; font-family: Arial, sans-serif; font-size: 0.95rem; font-weight: 600; cursor: pointer; transition: opacity 0.2s;"
                        onmouseover="this.style.opacity='0.85'"
                        onmouseout="this.style.opacity='1'">
                        Salvar produto
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection