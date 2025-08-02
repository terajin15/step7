@extends('layouts.app')

@section('content')
<div class="container">
    <h1>商品情報一覧</h1>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <form method="GET" class="mb-3">
        商品名：
        <input type="text" name="product_name" value="{{ request('product_name') }}">

        企業名：
        <select name="company_id">
            <option value="">-- 全て --</option>
            @foreach ($companies as $company)
                <option value="{{ $company->id }}" {{ request('company_id') == $company->id ? 'selected' : '' }}>
                    {{ $company->name }}
                </option>
            @endforeach
        </select>

        <button type="submit">検索</button>
    </form>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th><th>商品名</th><th>企業名</th><th>価格</th><th>操作</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ $product->product_name }}</td>
                <td>{{ $product->company->name }}</td>
                <td>{{ $product->price }}</td>
                <td>
                    <form method="POST" action="{{ route('products.destroy') }}" style="display:inline">
                        @csrf
                        <input type="hidden" name="delete_id" value="{{ $product->id }}">
                        <button type="submit" onclick="return confirm('本当に削除しますか？')">削除</button>
                    </form>
                    <a href="{{ url('/edit_product?id=' . $product->id) }}">編集</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
