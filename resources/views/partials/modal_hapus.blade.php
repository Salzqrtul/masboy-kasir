<div class="modal" id="m-hapus">
    <div class="modal-box">
        <h3 data-judul>Hapus data?</h3>
        <p data-pesan>Data yang dihapus tidak bisa dikembalikan.</p>
        <form method="POST" action="#">
            @csrf
            <input type="hidden" name="_method" value="DELETE">
            <div class="modal-actions">
                <button type="button" class="btn btn-line" data-close>Batal</button>
                <button type="submit" class="btn">Ya, hapus</button>
            </div>
        </form>
    </div>
</div>
