-- Refuse toute nouvelle réservation confirmée qui chevauche une réservation
-- confirmée du même bungalow. Les périodes sont [arrivee, depart[.
CREATE TRIGGER IF NOT EXISTS reservation_sans_chevauchement
BEFORE INSERT ON reservation
WHEN NEW.statut = 'CONFIRMEE'
 AND EXISTS (
    SELECT 1
    FROM reservation AS existante
    WHERE existante.id_bungalow = NEW.id_bungalow
      AND existante.statut = 'CONFIRMEE'
      AND existante.arrivee < NEW.depart
      AND NEW.arrivee < existante.depart
 )
BEGIN
    SELECT RAISE(ABORT, 'CHEVAUCHEMENT');
END;
