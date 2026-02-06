<?php

namespace App\Entity;

use App\Repository\PublicationRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PublicationRepository::class)]
class Publication
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $Titre = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $Contenu = null;

    // Ici, Doctrine utilise DateTimeImmutable par défaut
    #[ORM\Column]
    private ?\DateTimeImmutable $dateCreation = null;

    #[ORM\Column(nullable: true)]
    private ?int $Likes = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $image = null;

    #[ORM\OneToMany(targetEntity: Commentaire::class, mappedBy: 'publication', orphanRemoval: true)]
    private Collection $commentaires;

    #[ORM\OneToMany(targetEntity: Like::class, mappedBy: 'publication', orphanRemoval: true)]
    private Collection $likes;

    public function __construct()
    {
        $this->commentaires = new ArrayCollection();
        $this->likes = new ArrayCollection();
        // On initialise la date par défaut à la création
        $this->dateCreation = new \DateTimeImmutable();
        $this->Likes = 0;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitre(): ?string
    {
        return $this->Titre;
    }

    public function setTitre(string $Titre): static
    {
        $this->Titre = $Titre;
        return $this;
    }

    public function getContenu(): ?string
    {
        return $this->Contenu;
    }

    public function setContenu(string $Contenu): static
    {
        $this->Contenu = $Contenu;
        return $this;
    }

    // --- LA CORRECTION EST ICI ---
    // On utilise \DateTimeInterface pour accepter DateTime ET DateTimeImmutable
    public function getdateCreation(): ?\DateTimeInterface 
    {
        return $this->dateCreation;
    }

    public function setdateCreation(\DateTimeInterface $dateCreation): static
    {
        // On convertit en Immutable si nécessaire pour correspondre à la propriété
        if ($dateCreation instanceof \DateTime) {
            $dateCreation = \DateTimeImmutable::createFromMutable($dateCreation);
        }
        $this->dateCreation = $dateCreation;
        return $this;
    }
    // ------------------------------

    public function getLikesCount(): ?int
    {
        return $this->Likes;
    }

    public function setLikes(?int $Likes): static
    {
        $this->Likes = $Likes;
        return $this;
    }

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function setImage(?string $image): self
    {
        $this->image = $image;
        return $this;
    }

    /**
     * @return Collection<int, Commentaire>
     */
    public function getCommentaires(): Collection
    {
        return $this->commentaires;
    }

    public function addCommentaire(Commentaire $commentaire): static
    {
        if (!$this->commentaires->contains($commentaire)) {
            $this->commentaires->add($commentaire);
            $commentaire->setPublication($this);
        }
        return $this;
    }

    public function removeCommentaire(Commentaire $commentaire): static
    {
        if ($this->commentaires->removeElement($commentaire)) {
            if ($commentaire->getPublication() === $this) {
                $commentaire->setPublication(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, Like>
     */
    public function getLikes(): Collection
    {
        return $this->likes;
    }
}