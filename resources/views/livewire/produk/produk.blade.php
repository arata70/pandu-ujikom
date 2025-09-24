<style>
    .parent {
        display: grid;
        grid-template-columns: repeat(8, 1fr);
        grid-template-rows: repeat(8, 1fr);
        gap: 8px;
    }

    .div1 {
        grid-column: span 8 / span 8;
        grid-row: span 2 / span 2;
    }

    .div2 {
        grid-column: span 2 / span 2;
        grid-row: span 3 / span 3;
        grid-row-start: 3;
    }

    .div3 {
        grid-column: span 2 / span 2;
        grid-row: span 3 / span 3;
        grid-column-start: 3;
        grid-row-start: 3;
    }

    .div4 {
        grid-column: span 2 / span 2;
        grid-row: span 3 / span 3;
        grid-column-start: 5;
        grid-row-start: 3;
    }

    .div5 {
        grid-column: span 2 / span 2;
        grid-row: span 3 / span 3;
        grid-column-start: 7;
        grid-row-start: 3;
    }

    .div6 {
        grid-column: span 2 / span 2;
        grid-row: span 3 / span 3;
        grid-row-start: 6;
    }

    .div7 {
        grid-column: span 2 / span 2;
        grid-row: span 3 / span 3;
        grid-column-start: 3;
        grid-row-start: 6;
    }

    .div8 {
        grid-column: span 2 / span 2;
        grid-row: span 3 / span 3;
        grid-column-start: 5;
        grid-row-start: 6;
    }

    .div9 {
        grid-column: span 2 / span 2;
        grid-row: span 3 / span 3;
        grid-column-start: 7;
        grid-row-start: 6;
    }


    #search {
        margin-top: 20px;
        margin-bottom: 20px;
        display: flex;
        margin-left: 450px;
    }
</style>
<div class="parent">
    <div class="div1">
        <div class="join max-w-sm" id="search">
            <input class="input join-item" placeholder="Search" />
            <button class="btn btn-outline btn-secondary join-item">Search</button>
        </div>


    </div>
    <div class="div2">
        <div class="card group hover:shadow-sm sm:max-w-sm">
            <figure>
                <img src="{{ asset('image/produk.jpeg') }}" alt="Shoes"
                    class="transition-transform duration-500 group-hover:scale-110" />
            </figure>
            <div class="card-body">
                <h5 class="card-title mb-2.5">Card title</h5>
                <p class="mb-6">Nike Air Max is a popular line of athletic shoes that feature Nike's signature Air
                    cushioning
                    technology in the sole.</p>
                <div class="card-actions">
                    <a href="/pembelian"><button class="btn btn-primary">Buy Now</button> </a>
                    <button class="btn btn-soft">Add to cart</button>
                </div>
            </div>
        </div>
    </div>
    <div class="div3">
        <div class="card group hover:shadow-sm sm:max-w-sm">
            <figure>
                <img src="{{ asset('image/produk.jpeg') }}" alt="Shoes"
                    class="transition-transform duration-500 group-hover:scale-110" />
            </figure>
            <div class="card-body">
                <h5 class="card-title mb-2.5">Card title</h5>
                <p class="mb-6">Nike Air Max is a popular line of athletic shoes that feature Nike's signature Air
                    cushioning
                    technology in the sole.</p>
                <div class="card-actions">
                    <a href="/pembelian"><button class="btn btn-primary">Buy Now</button> </a>
                    <button class="btn btn-soft">Add to cart</button>
                </div>
            </div>
        </div>
    </div>
    <div class="div4">
        <div class="card group hover:shadow-sm sm:max-w-sm">
            <figure>
                <img src="{{ asset('image/produk.jpeg') }}" alt="Shoes"
                    class="transition-transform duration-500 group-hover:scale-110" />
            </figure>
            <div class="card-body">
                <h5 class="card-title mb-2.5">Card title</h5>
                <p class="mb-6">Nike Air Max is a popular line of athletic shoes that feature Nike's signature Air
                    cushioning
                    technology in the sole.</p>
                <div class="card-actions">
                    <a href="/pembelian"><button class="btn btn-primary">Buy Now</button> </a>
                    <button class="btn btn-soft">Add to cart</button>
                </div>
            </div>
        </div>
    </div>
    <div class="div5">
        <div class="card group hover:shadow-sm sm:max-w-sm">
            <figure>
                <img src="{{ asset('image/produk.jpeg') }}" alt="Shoes"
                    class="transition-transform duration-500 group-hover:scale-110" />
            </figure>
            <div class="card-body">
                <h5 class="card-title mb-2.5">Card title</h5>
                <p class="mb-6">Nike Air Max is a popular line of athletic shoes that feature Nike's signature Air
                    cushioning
                    technology in the sole.</p>
                <div class="card-actions">
                    <a href="/pembelian"><button class="btn btn-primary">Buy Now</button> </a>
                    <button class="btn btn-soft">Add to cart</button>
                </div>
            </div>
        </div>
    </div>
    <div class="div6">
        <div class="card group hover:shadow-sm sm:max-w-sm">
            <figure>
                <img src="{{ asset('image/produk.jpeg') }}" alt="Shoes"
                    class="transition-transform duration-500 group-hover:scale-110" />
            </figure>
            <div class="card-body">
                <h5 class="card-title mb-2.5">Card title</h5>
                <p class="mb-6">Nike Air Max is a popular line of athletic shoes that feature Nike's signature Air
                    cushioning
                    technology in the sole.</p>
                <div class="card-actions">
                    <a href="/pembelian"><button class="btn btn-primary">Buy Now</button> </a>
                    <button class="btn btn-soft">Add to cart</button>
                </div>
            </div>
        </div>
    </div>
    <div class="div7">
        <div class="card group hover:shadow-sm sm:max-w-sm">
            <figure>
                <img src="{{ asset('image/produk.jpeg') }}" alt="Shoes"
                    class="transition-transform duration-500 group-hover:scale-110" />
            </figure>
            <div class="card-body">
                <h5 class="card-title mb-2.5">Card title</h5>
                <p class="mb-6">Nike Air Max is a popular line of athletic shoes that feature Nike's signature Air
                    cushioning
                    technology in the sole.</p>
                <div class="card-actions">
                    <a href="/pembelian"><button class="btn btn-primary">Buy Now</button> </a>
                    <button class="btn btn-soft">Add to cart</button>
                </div>
            </div>
        </div>
    </div>
    <div class="div8">
        <div class="card group hover:shadow-sm sm:max-w-sm">
            <figure>
                <img src="{{ asset('image/produk.jpeg') }}" alt="Shoes"
                    class="transition-transform duration-500 group-hover:scale-110" />
            </figure>
            <div class="card-body">
                <h5 class="card-title mb-2.5">Card title</h5>
                <p class="mb-6">Nike Air Max is a popular line of athletic shoes that feature Nike's signature Air
                    cushioning
                    technology in the sole.</p>
                <div class="card-actions">
                    <a href="/pembelian"><button class="btn btn-primary">Buy Now</button> </a>
                    <button class="btn btn-soft">Add to cart</button>
                </div>
            </div>
        </div>
    </div>
    <div class="div9">
        <div class="card group hover:shadow-sm sm:max-w-sm">
            <figure>
                <img src="{{ asset('image/produk.jpeg') }}" alt="Shoes"
                    class="transition-transform duration-500 group-hover:scale-110" />
            </figure>
            <div class="card-body">
                <h5 class="card-title mb-2.5">Card title</h5>
                <p class="mb-6">Nike Air Max is a popular line of athletic shoes that feature Nike's signature Air
                    cushioning
                    technology in the sole.</p>
                <div class="card-actions">
                    <a href="/pembelian"><button class="btn btn-primary">Buy Now</button> </a>
                    <button class="btn btn-soft">Add to cart</button>
                </div>
            </div>
        </div>
    </div>
</div>