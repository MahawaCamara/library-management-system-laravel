@extends('welcome')
@section('contenu')
    <!-- Paragraphe d'accueil stylisé -->
    <div class="mb-5 p-5 rounded shadow-sm" style=" font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
    <h2 class="mb-3" style="color: #0d6efd; font-weight: bold; font-size: 2rem;">
        📚 Bienvenue dans votre bibliothèque en ligne
    </h2>
    <p class="text-dark" style="font-size: 1.1rem; line-height: 1.7;">
        Explorez un large éventail de livres soigneusement organisés par catégories : littérature, sciences, arts, santé, et bien plus encore. Cette plateforme vous permet d’accéder facilement à vos ouvrages préférés, où que vous soyez.
    </p>
    <p class="text-dark" style="font-size: 1.05rem;">
        Gérez vos publications, parcourez les titres ajoutés récemment, ou retrouvez vos coups de cœur. Avec une interface intuitive et des fonctionnalités pensées pour vous, chaque visite devient un vrai plaisir.
    </p>
    <p class="text-dark" style="font-size: 1rem;">
        Utilisez les boutons ci-dessous pour modifier ou supprimer un livre, ou naviguez facilement avec la pagination. Bonne lecture 📖 !
    </p>
    </div>

  <div class="row gap-5">
    @foreach ($livres as $livre)
      <div class="card mx-auto p-0" style="width: 18rem;">
        <img
          src="{{ asset('storage/' . $livre->cover_image) }}"
          class="card-img-top"
          style="width: 100%; height: 230px;"
          alt="Couverture du livre"
        >
        <div class="card-body">
          <h4 class="card-title">
            <strong>Auteur :</strong>
            {{ $livre->author_first_name }} {{ $livre->author_last_name }}
          </h4>
          <h6 class="card-title">
            <strong>Titre :</strong> {{ $livre->title }}
          </h6>
          <h6 class="card-title">
            <strong>Date création :</strong>
            {{ \Carbon\Carbon::parse($livre->created_at)->format('d M Y') }}
          </h6>
          <h6 class="card-title">
            <strong>Catégorie :</strong>
            <span class="badge text-bg-success">{{ $livre->category }}</span>
          </h6>
          <p class="card-text">
            <strong>Description :</strong> {{ $livre->description }}
          </p>

          <div class="d-flex gap-2">
            {{-- Trigger édition --}}
            <button
              class="btn btn-secondary"
              data-bs-toggle="modal"
              data-bs-target="#editModal-{{ $livre->id }}"
            >Modifier</button>

            {{-- Trigger suppression --}}
            <button
              class="btn btn-danger"
              data-bs-toggle="modal"
              data-bs-target="#deleteModal-{{ $livre->id }}"
            >Supprimer</button>
          </div>
        </div>
      </div>

      {{-- Modal de confirmation d’édition --}}
      <div
        class="modal fade"
        id="editModal-{{ $livre->id }}"
        tabindex="-1"
        aria-labelledby="editModalLabel-{{ $livre->id }}"
        aria-hidden="true"
      >
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="editModalLabel-{{ $livre->id }}">
                Confirmer la modification
              </h5>
              <button
                type="button"
                class="btn-close"
                data-bs-dismiss="modal"
                aria-label="Close"
              ></button>
            </div>
            <div class="modal-body">
              Êtes-vous sûr de vouloir modifier « {{ $livre->title }} » ?
            </div>
            <div class="modal-footer">
              <button
                type="button"
                class="btn btn-secondary"
                data-bs-dismiss="modal"
              >Annuler</button>
              <a
                href="{{ route('livres.edit', $livre->id) }}"
                class="btn btn-primary"
              >Oui, modifier</a>
            </div>
          </div>
        </div>
      </div>

      {{-- Modal de confirmation de suppression --}}
      <div
        class="modal fade"
        id="deleteModal-{{ $livre->id }}"
        tabindex="-1"
        aria-labelledby="deleteModalLabel-{{ $livre->id }}"
        aria-hidden="true"
      >
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="deleteModalLabel-{{ $livre->id }}">
                Confirmer la suppression
              </h5>
              <button
                type="button"
                class="btn-close"
                data-bs-dismiss="modal"
                aria-label="Close"
              ></button>
            </div>
            <div class="modal-body">
              Voulez-vous vraiment supprimer « {{ $livre->title }} » ?
            </div>
            <div class="modal-footer">
              <button
                type="button"
                class="btn btn-secondary"
                data-bs-dismiss="modal"
              >Non</button>
              <form
                action="{{ route('livres.destroy', $livre->id) }}"
                method="POST"
                class="d-inline"
              >
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                  Oui, supprimer
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
    @endforeach
  </div>

 <!-- Pagination personnalisée -->
    <div class="d-flex justify-content-center mt-4">
    <nav>
        <ul class="pagination">

        {{-- Bouton Précédent --}}
        @if ($livres->onFirstPage())
            <li class="page-item disabled"><span class="page-link">Précédent</span></li>
        @else
            <li class="page-item">
            <a class="page-link" href="{{ $livres->previousPageUrl() }}">Précédent</a>
            </li>
        @endif

        {{-- Liens de pages --}}
        @foreach ($livres->getUrlRange(1, $livres->lastPage()) as $page => $url)
            <li class="page-item {{ $livres->currentPage() === $page ? 'active' : '' }}">
            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
            </li>
        @endforeach

        {{-- Bouton Suivant --}}
        @if ($livres->hasMorePages())
            <li class="page-item">
            <a class="page-link" href="{{ $livres->nextPageUrl() }}">Suivant</a>
            </li>
        @else
            <li class="page-item disabled"><span class="page-link">Suivant</span></li>
        @endif

        </ul>
    </nav>
    </div>
<!-- bloc pour les scripts d'alert-->
@if(session('success'))
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        Swal.fire({
          icon: 'success',
          title: 'Succès !',
          text: "{{ session('success') }}",
          showConfirmButton: false,
          timer: 3000,
          timerProgressBar: true,
          didOpen: () => {
            Swal.showLoading();
          },
        });
      });
    </script>
  @endif
@endsection
