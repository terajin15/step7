@extends('layouts.app')

@section('content')
<head>
    <meta charset="UTF-8">
    <title>商品情報編集画面</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>

<div class="container">
    <h2>商品情報編集画面</h2>

    <form action="{{ route('product.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <p><strong>ID:</strong> {{ $product->id }}</p>

        <div>
            <label>商品名<span style="color:red;">*</span></label><br>
            <input type="text" name="product_name" value="{{ old('product_name', $product->product_name) }}">
        </div>

        <div>
            <label>メーカー名<span style="color:red;">*</span></label><br>
            <select name="maker_id">
                @foreach($makers as $maker)
                    <option value="{{ $maker->id }}" {{ $product->maker_id == $maker->id ? 'selected' : '' }}>
                        {{ $maker->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label>価格<span style="color:red;">*</span></label><br>
            <input type="number" name="price" value="{{ old('price', $product->price) }}">
        </div>

        <div>
            <label>在庫数<span style="color:red;">*</span></label><br>
            <input type="number" name="stock" value="{{ old('stock', $product->stock) }}">
        </div>

        <div>
            <label>コメント</label><br>
            <textarea name="comment">{{ old('comment', $product->comment) }}</textarea>
        </div>

        <div>
            <label>商品画像：</label><br>
            @if ($product->image_path)
                <img src="{{ asset('storage/' . $product->image_path) }}" width="150"><br>
                <label>
                    <input type="checkbox" name="delete_image"> 画像を削除する
                </label><br>
            @endif
            <input type="file" name="image">
        </div>

        <br>
        <button type="submit" class="btn btn-orange">更新</button>
        <a href="{{ route('product.show', $product->id) }}" class="btn btn-blue">戻る</a>
    </form>
</div>
@endsection


