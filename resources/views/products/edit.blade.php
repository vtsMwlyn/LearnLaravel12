<x-layout.main>
    <h1 class="text-xl font-bold">Edit Product</h1>

    <form action="{{ route('update-product', $product->id) }}" method="post" class="mt-8 w-1/2 flex flex-col item-stretch gap-4">
        @csrf
        
        <x-input type="text" name="name" placeholder="Product name" value="{{ $product->name }}" />
        <x-input type="text" name="variant" placeholder="Product variant" value="{{ $product->variant }}" />
        <x-input type="number" name="price" placeholder="Product price" value="{{ $product->price }}" />
        <x-input type="number" name="stock" placeholder="Product stock" value="{{ $product->stock }}" />

        <p class="mt-4">Choose category:</p>
        @php
            $category_array = $product->categories->pluck('id')->toArray();
        @endphp

        @foreach ($categories as $c)
            @php
                $is_checked = false;

                if(in_array($c->id, $category_array)){
                    $is_checked = true;
                }
            @endphp

            <div class="flex items-center gap-2">
                <input type="checkbox" name="category_id[]" id="cb{{ $loop->iteration }}" value="{{ $c->id }}" @if($is_checked) checked @endif>
                <label for="cb{{ $loop->iteration }}">{{ $c->name }}</label>
            </div> 
        @endforeach

        <x-button type="submit" class="bg-blue-600">Save</x-button>
    </form>
</x-layout.main>
