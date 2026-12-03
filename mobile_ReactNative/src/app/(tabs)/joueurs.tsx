import { ScrollView, StyleSheet, Text, TouchableOpacity, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";

// Données d'exemple pour afficher l'interface (remplacées plus tard par l'API)
const joueurs = [
  { id: 1, numero: 1, prenom: "Mathieu", nom: "Lacroix", poste: "Gardien", equipe: "Paris FC", age: 29, blesse: false },
  { id: 2, numero: 4, prenom: "Raphaël", nom: "Duval", poste: "Défenseur", equipe: "Paris FC", age: 28, blesse: true },
  { id: 3, numero: 10, prenom: "Théo", nom: "Lemaire", poste: "Milieu", equipe: "Paris FC", age: 25, blesse: false },
  { id: 4, numero: 9, prenom: "Nicolas", nom: "Barre", poste: "Attaquant", equipe: "Lyon United", age: 27, blesse: false },
];

export default function JoueursScreen() {
  return (
    // SafeAreaView protège l'affichage en haut et en bas de l'écran
    <SafeAreaView style={styles.ecran}>
      {/* ScrollView permet de faire défiler la liste */}
      <ScrollView contentContainerStyle={styles.contenu}>
        {/* En-tête de la page */}
        <View style={styles.entete}>
          <Text style={styles.titre}>Mes joueurs</Text>
          <Text style={styles.sousTitre}>Effectif de vos équipes</Text>
        </View>

        {/* Bouton d'interface (pas encore relié au backend) */}
        <TouchableOpacity style={styles.bouton} activeOpacity={0.8}>
          <Text style={styles.boutonTexte}>+ Ajouter un joueur</Text>
        </TouchableOpacity>

        {/* On parcourt le tableau "joueurs" pour afficher une carte par joueur */}
        {joueurs.map((joueur) => (
          <View key={joueur.id} style={styles.carte}>
            {/* Numéro du joueur dans un rond */}
            <View style={styles.numero}>
              <Text style={styles.numeroTexte}>#{joueur.numero}</Text>
            </View>

            {/* Infos du joueur */}
            <View style={styles.infos}>
              <Text style={styles.nomJoueur}>
                {joueur.prenom} {joueur.nom}
              </Text>
              <Text style={styles.details}>
                {joueur.poste} • {joueur.equipe} • {joueur.age} ans
              </Text>
            </View>

            {/* Badge vert si apte, rouge si blessé */}
            <View style={[styles.badge, joueur.blesse ? styles.badgeRouge : styles.badgeVert]}>
              <Text style={joueur.blesse ? styles.texteRouge : styles.texteVert}>
                {joueur.blesse ? "Blessé" : "Apte"}
              </Text>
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
  numero: {
    width: 44,
    height: 44,
    borderRadius: 22,
    backgroundColor: "#e4f3e8",
    alignItems: "center",
    justifyContent: "center",
  },
  numeroTexte: {
    color: "#08794b",
    fontSize: 14,
    fontWeight: "bold",
  },
  infos: {
    flex: 1, // Prend tout l'espace disponible au milieu
  },
  nomJoueur: {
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
    paddingHorizontal: 10,
    paddingVertical: 5,
    borderRadius: 999,
  },
  badgeVert: {
    backgroundColor: "#e4f3e8",
  },
  texteVert: {
    color: "#08794b",
    fontSize: 12,
    fontWeight: "bold",
  },
  badgeRouge: {
    backgroundColor: "#fceaea",
  },
  texteRouge: {
    color: "#b42318",
    fontSize: 12,
    fontWeight: "bold",
  },
});
