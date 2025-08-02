<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>商品詳細</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>

    <div class="detail-container">
        <h2>商品情報詳細画面</h2>
        <table class="detail-table">
            <tr>
                <th>ID</th>
                <td>{{ $product->id }}</td>
            </tr>
            <tr>
                <th>商品画像</th>
                <td>
                    @if ($product->image_path)
                        <img src="{{ asset('storage/' . $product->image_path) }}" width="200">
                    @else
                        画像なし
                    @endif
                </td>
            </tr>
            
            <tr>
                <th>商品名</th>
                <td>{{ $product->product_name }}</td>
            </tr>
            <tr>
                <th>メーカー</th>
                <td>{{ $product->maker->name }}</td>
            </tr>
            <tr>
                <th>価格</th>
                <td>￥{{ $product->price }}</td>
            </tr>
            <tr>
                <th>在庫数</th>
                <td>{{ $product->stock }}</td>
            </tr>
            <tr>
                <th>コメント</th>
                <td>
                        <textarea>{{ $product->comment }}</textarea>
                </td>
            </tr>
        </table>
    
        <div class="button-group">
            <a href="{{ route('product.edit', $product->id) }}" class="btn btn-orange">編集</a>
            <a href="{{ route('home') }}" class="btn btn-blue">戻る</a>
        </div>
    </div>
</html>
