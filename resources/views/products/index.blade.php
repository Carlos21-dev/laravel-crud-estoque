<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Estoque de Tecnologia</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        a, button {
            cursor: pointer;
        }

        form {
            display: inline;
        }
    </style>
</head>
<body>

    <h1>Estoque de Tecnologia</h1>

    <a href="{{ route('products.create') }}">
        Cadastrar produto
    </a>

    <table>
        <thead>
            <tr>
                <th>Nome</th>
                <th>Quantidade</th>
                <th>Descrição</th>
                <th>Preço</th>
                <th>Ações</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($products as $product)
                <tr>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->quantity }}</td>
                    <td>{{ $product->description }}</td>
                    <td>
                        R$ {{ number_format($product->price, 2, ',', '.') }}
                    </td>
                    <td>
                        <a href="{{ route('products.edit', $product) }}">
                            Editar
                        </a>

                        <form action="{{ route('products.destroy', $product) }}" method="POST">
                            @csrf
                            @method('DELETE')

                            <button type="submit">
                                Excluir
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">
                        Nenhum produto cadastrado.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>