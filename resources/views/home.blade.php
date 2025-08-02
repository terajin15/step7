<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>商品一覧画面</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>

<h2>商品一覧画面</h2>

<div class="search-form">
    <form method="GET" action="{{ route('home') }}">
        <input type="text" name="keyword" placeholder="検索キーワード">

        <select name="maker_id">
            <option value="">メーカー名</option>
            @foreach ($makers as $maker)
                <option value="{{ $maker->id }}" {{ request('maker_id') == $maker->id ? 'selected' : '' }}>
                    {{ $maker->name }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="btn btn-blue">検索</button>
    </form>
</div>

<a href="{{ route('product.create') }}" class="btn btn-orange">新規登録</a>


<table>
    <tr>
        <th>ID</th>
        <th>商品画像</th>
        <th>商品名</th>
        <th>価格</th>
        <th>在庫数</th>
        <th>メーカー名</th>
        <th>操作</th>
    </tr>

    @foreach ($products as $product)
    <tr>
        <td>{{ $product->id }}</td>
        <td>
            @if ($product->image_path)
                <img src="{{ asset('storage/' . $product->image_path) }}" alt="商品画像" width="80">
            @else
                画像なし
            @endif
        </td>
        <td>{{ $product->product_name }}</td>
        <td>¥{{ $product->price }}</td>
        <td>{{ $product->stock }}</td>
        <td>{{ $product->maker->name }}</td>
        <td>
            <a href="{{ route('product.show', ['id' => $product->id]) }}" class="btn btn-blue">詳細</a>
            <form style="display:inline;">
                <button type="button" class="btn btn-red">削除</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

<div class="pagination">
    {{ $products->links() }}
</div>

</body>
</html>
