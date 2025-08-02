@extends('layouts.app')

@section('content')
<div class="container">
    <h2>商品新規登録画面</h2>

    <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div>
            <label>商品名<span style="color:red;">*</span></label><br>
            <input type="text" name="product_name" value="{{ old('product_name') }}">
        </div>

        <div>
            <label>メーカー名<span style="color:red;">*</span></label><br>
            <select name="maker_id">
                @foreach($makers as $maker)
                    <option value="{{ $maker->id }}">{{ $maker->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label>価格<span style="color:red;">*</span></label><br>
            <input type="number" name="price" value="{{ old('price') }}">
        </div>

        <div>
            <label>在庫数<span style="color:red;">*</span></label><br>
            <input type="number" name="stock" value="{{ old('stock') }}">
        </div>

        <div>
            <label>コメント</label><br>
            <textarea name="comment">{{ old('comment') }}</textarea>
        </div>

        <div>
            <label>商品画像</label><br>
            <input type="file" name="image">
        </div>

        <br>
        <button type="submit" class="btn btn-orange">新規登録</button>
        <a href="{{ route('home') }}" class="btn btn-blue">戻る</a>
    </form>
</div>
@endsection