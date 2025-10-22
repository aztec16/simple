<section class="card bg-dark text-light mb-4 border-light">
    <div class="card-body">
        <form method="POST" action="{{ route('posts.store') }}">
            @csrf
            <div class="mb-3">
            <textarea id="content" name="content" class="form-control bg-dark text-light" 
                        placeholder="Что нового?" 
                        rows="3"
                        aria-label="Создать новую запись"></textarea>
            </div>
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <button type="button" class="btn btn-outline-light me-2">
                    <i class="bi bi-image"></i> Фото
                    </button>
                    <button type="button" class="btn btn-outline-light">
                    <i class="bi bi-link-45deg"></i> Ссылка
                    </button>
                </div>
                <button type="submit" class="btn btn-outline-light">Опубликовать</button>
            </div>
        </form>
    </div>
</section>