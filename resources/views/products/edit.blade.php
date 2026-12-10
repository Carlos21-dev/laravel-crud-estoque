<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Produto</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        form {
            max-width: 400px;
        }

        label {
            display: block;
            margin-top: 15px;
        }

        input, textarea {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
        }

        button {
            margin-top: 20px;
            padding: 10px;
            cursor: pointer;
        }

        .error {
            color: red;
        }
    </style>
</head>
<body>

    <h1>Editar Produto</h1>

    <form action="{{ route('products.update', $product) }}" method="POST">

        @csrf
        @method('PUT')

        <label for="name">Nome</label>
        <input type="text" id="name" name="name"
               value="{{ old('name', $product->name) }}" required>

        @error('name')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="quantity">Quantidade</label>
        <input type="number" id="quantity" name="quantity"
               value="{{ old('quantity', $product->quantity) }}"
               min="0" required>

        @error('quantity')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="description">Descrição</label>
        <textarea id="description" name="description"
                  required>{{ old('description', $product->description) }}</textarea>

        @error('description')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="price">Preço</label>
        <input type="number" id="price" name="price"
               value="{{ old('price', $product->price) }}"
               min="0" step="0.01" required>

        @error('price')
            <p class="error">{{ $message }}</p>
        @enderror

        <button type="submit">Salvar alterações</button>

        <a href="{{ route('products.index') }}">Voltar</a>

    </form>

</body>
</html>