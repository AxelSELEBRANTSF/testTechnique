using System.ComponentModel.DataAnnotations;

namespace CrudApp.Models
{
    public class Equipment
    {
        public int Id { get; set; }

        [Required, StringLength(50)]
        public string Reference { get; set; } = string.Empty; // Référence unique

        [Required, StringLength(150)]
        public string Name { get; set; } = string.Empty; // Nom du matériel

        [Required, StringLength(100)]
        public string Category { get; set; } = string.Empty; // Catégorie

        [StringLength(1000)]
        public string? Description { get; set; } // Description

        [Range(0, 10000)]
        public decimal RentalPricePerDay { get; set; } // Prix de location par jour

        public bool IsAvailable { get; set; } = true; // Disponibilité

        public DateTime CreatedAt { get; set; } = DateTime.UtcNow; // Date d’ajout
    }
}
