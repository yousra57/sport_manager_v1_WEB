import { ScrollView, StyleSheet, Text, TouchableOpacity, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";

// Données d'exemple pour afficher l'interface (remplacées plus tard par l'API)
const equipes = [
  { id: 1, nom: "Paris FC", creation: "01/01/2024", nbJoueurs: 11, couleur: "#0055A4" },
  { id: 2, nom: "Lyon United", creation: "01/01/2024", nbJoueurs: 11, couleur: "#1E3A8A" },
  { id: 3, nom: "Marseille City", creation: "01/01/2024", nbJoueurs: 11, couleur: "#00AEEF" },
];

export default function EquipesScreen() {
  return (
    // SafeAreaView évite que le contenu passe sous l'heure ou l'encoche du téléphone
    <SafeAreaView style={styles.ecran}>
      {/* ScrollView permet de faire défiler la page vers le bas */}
      <ScrollView contentContainerStyle={styles.contenu}>
        {/* En-tête de la page */}
        <View style={styles.entete}>
          <Text style={styles.titre}>Mes équipes</Text>
          <Text style={styles.sousTitre}>Liste des équipes de votre club</Text>
        </View>

        {/* Bouton d'interface (pas encore relié au backend) */}
        <TouchableOpacity style={styles.bouton} activeOpacity={0.8}>
          <Text style={styles.boutonTexte}>+ Créer une équipe</Text>
        </TouchableOpacity>

        {/* On parcourt le tableau "equipes" pour afficher une carte par équipe */}
        {equipes.map((equipe) => (
          <View key={equipe.id} style={styles.carte}>
            {/* Pastille avec la couleur de l'équipe */}
            <View style={[styles.pastille, { backgroundColor: equipe.couleur }]}>
              <Text style={styles.pastilleTexte}>{equipe.nom[0]}</Text>
            </View>

            {/* Infos de l'équipe */}
            <View style={styles.infos}>
              <Text style={styles.nomEquipe}>{equipe.nom}</Text>
              <Text style={styles.details}>Créée le {equipe.creation}</Text>
            </View>

            {/* Badge du nombre de joueurs */}
            <View style={styles.badge}>
              <Text style={styles.badgeTexte}>{equipe.nbJoueurs} joueurs</Text>
            </View>
          </View>
        ))}
      </ScrollView>
    </SafeAreaView>
  );
}

// Styles de la page (équivalent du CSS en React Native)
const styles = StyleSheet.create({
  ecran: {
    flex: 1,
    backgroundColor: "#f4f7f5",
  },
  contenu: {
    padding: 16,
    gap: 12,
  },
  entete: {
    marginBottom: 4,
  },
  titre: {
    fontSize: 26,
    fontWeight: "bold",
    color: "#14251d",
  },
  sousTitre: {
    fontSize: 14,
    color: "#6b7a72",
    marginTop: 4,
  },
  bouton: {
    backgroundColor: "#08794b",
    paddingVertical: 12,
    borderRadius: 12,
    alignItems: "center",
    marginBottom: 4,
  },
  boutonTexte: {
    color: "#ffffff",
    fontSize: 15,
    fontWeight: "bold",
  },
  carte: {
    flexDirection: "row", // Aligne les éléments côte à côte
    alignItems: "center",
    backgroundColor: "#ffffff",
    padding: 14,
    borderRadius: 14,
    borderWidth: 1,
    borderColor: "#e4ebe6",
    gap: 12,
  },
  pastille: {
    width: 44,
    height: 44,
    borderRadius: 22,
    alignItems: "center",
    justifyContent: "center",
  },
  pastilleTexte: {
    color: "#ffffff",
    fontSize: 18,
    fontWeight: "bold",
  },
  infos: {
    flex: 1, // Prend tout l'espace disponible au milieu
  },
  nomEquipe: {
    fontSize: 16,
    fontWeight: "bold",
    color: "#14251d",
  },
  details: {
    fontSize: 13,
    color: "#6b7a72",
    marginTop: 2,
  },
  badge: {
    backgroundColor: "#e4f3e8",
    paddingHorizontal: 10,
    paddingVertical: 5,
    borderRadius: 999,
  },
  badgeTexte: {
    color: "#08794b",
    fontSize: 12,
    fontWeight: "bold",
  },
});
