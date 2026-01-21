<x-layouts.app>
  <section class="max-w-7xl mx-auto py-12 px-6">
    <nav class="mb-6">
      <div class="breadcrumbs">
        <ul>
          <li><a href="{{ route('home') }}" class="link link-neutral">Beranda</a></li>
          <li><a href="#" class="link link-neutral">Event</a></li>
          <li>{{ $event->judul }}</li>
        </ul>
      </div>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <!-- Left -->
      <div class="lg:col-span-2">
        <div class="card bg-base-100 shadow">
          <figure>
            <img src="{{ $event->gambar
  ? asset('storage/' . $event->gambar)
  : 'https://img.daisyui.com/images/stock/photo-1606107557195-0e29a4b5b4aa.webp'
            }}" class="w-full h-96 object-cover">
          </figure>

          <div class="card-body">
            <h1 class="text-3xl font-extrabold">{{ $event->judul }}</h1>
            <p class="text-sm text-gray-500">
              {{ \Carbon\Carbon::parse($event->tanggal_waktu)->translatedFormat('d F Y, H:i') }} • {{ $event->lokasi }}
            </p>

            <p class="mt-4">{{ $event->deskripsi }}</p>

            <div class="divider"></div>

            <h3 class="text-xl font-bold">Pilih Tiket</h3>

            @foreach($event->tikets as $tiket)
              <div class="card card-side p-4 shadow-sm items-center mt-3">
                <div class="flex-1">
                  <h4 class="font-bold">{{ $tiket->tipe }}</h4>
                  <p class="text-sm">Stok: {{ $tiket->stok }}</p>
                </div>

                <div class="w-44 text-right">
                  <p class="font-bold">
                    {{ $tiket->harga ? 'Rp ' . number_format($tiket->harga, 0, ',', '.') : 'Gratis' }}
                  </p>

                  <input type="number" min="0" max="{{ $tiket->stok }}" id="qty-{{ $tiket->id }}"
                    class="input input-bordered w-16 text-center mt-2" value="0" data-price="{{ $tiket->harga }}"
                    data-name="{{ $tiket->tipe }}">
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </div>

      <!-- Right -->
      <aside>
        <div class="card p-4 shadow sticky top-24">
          <h4 class="font-bold">Ringkasan</h4>

          <div class="mt-3 flex justify-between">
            <span>Total</span>
            <span id="summaryTotal">Rp 0</span>
          </div>

          @auth
            <button onclick="openCheckout()" class="btn btn-primary mt-6 !bg-blue-900 text-white">
              Checkout
            </button>
          @else
            <a href="{{ route('login') }}" class="btn btn-primary mt-6">Login</a>
          @endauth
        </div>
      </aside>
    </div>

    <!-- MODAL CHECKOUT -->
    <dialog id="checkout_modal" class="modal">
      <form method="dialog" class="modal-box">
        <h3 class="font-bold text-lg">Konfirmasi Pembelian</h3>

        <div id="modalItems" class="mt-3 text-sm"></div>

        <div class="divider"></div>

        <!-- METODE PEMBAYARAN -->
        <div class="mt-3">
          <label class="font-semibold text-sm">Metode Pembayaran</label>
          <select id="payment_type_id" class="select select-bordered w-full">
            @foreach ($paymentTypes as $type)
              <option value="{{ $type->id }}">{{ $type->nama }}</option>
            @endforeach
          </select>
        </div>

        <div class="flex justify-between mt-4 font-bold">
          <span>Total</span>
          <span id="modalTotal">Rp 0</span>
        </div>

        <div class="modal-action">
          <button class="btn">Batal</button>
          <button type="button" id="confirmCheckout" class="btn btn-primary !bg-blue-900 text-white">
            Konfirmasi
          </button>
        </div>
      </form>
    </dialog>
  </section>

  <script>
    function openCheckout() {
      let total = 0;
      let html = '';

      document.querySelectorAll('input[id^="qty-"]').forEach(input => {
        const qty = Number(input.value);
        if (qty > 0) {
          const price = Number(input.dataset.price);
          total += qty * price;
          html += `<p>${input.dataset.name} x ${qty}</p>`;
        }
      });

      document.getElementById('modalItems').innerHTML = html || '<p>Tidak ada item</p>';
      document.getElementById('modalTotal').innerText = 'Rp ' + total.toLocaleString('id-ID');

      checkout_modal.showModal();
    }

    document.getElementById('confirmCheckout').addEventListener('click', async () => {
      const items = [];
      document.querySelectorAll('input[id^="qty-"]').forEach(input => {
        const qty = Number(input.value);
        if (qty > 0) {
          items.push({
            tiket_id: input.id.replace('qty-', ''),
            jumlah: qty
          });
        }
      });

      const paymentTypeId = document.getElementById('payment_type_id').value;

      const res = await fetch("{{ route('checkout.store') }}", {

        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
        },
        body: JSON.stringify({
          event_id: {{ $event->id }},
          payment_type_id: paymentTypeId,
          items: items
        })
      });

      const data = await res.json();
      window.location.href = data.redirect;
    });
  </script>
</x-layouts.app>