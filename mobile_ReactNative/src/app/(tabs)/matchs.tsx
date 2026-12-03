import { ScrollView, StyleSheet, Text, TouchableOpacity, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";

// Données d'exemple pour la page matchs (remplacées plus tard par l'API)
const statsMatchs = [
  { id: 1, label: "Matchs joués", valeur: 6 },
  { id: 2, label: "Victoires", valeur: 3 },
  { id: 3, label: "Défaites", valeur: 2 },
  { id: 4, label: "Matchs nuls", valeur: 1 },
];

const derniersMatchs = [
  { id: 1, domicile: "Paris FC", exterieur: "Lyon United", scoreDom: 3, scoreExt: 1, date: "02/12/2026" },
  { id: 2, domicile: "Lyon United", exterieur: "Marseille City", scoreDom: 2, scoreExt: 2, date: "30/11/2026" },
  { id: 3, domicile: "Marseille City", exterieur: "Paris FC", scoreDom: 0, scoreExt: 2, date: "28/11/2026" },
];

export default function MatchsScreen() {
  return (
    <SafeAreaView style={styles.ecran}>
      <ScrollView contentContainerStyle={styles.contenu}>
        {/* En-tête */}
        <View style={styles.entete}>
          <Text style={styles.titre}>Mes matchs</Text>
          <Text style={styles.sousTitre}>Résultats et simulation entre vos équipes</Text>
        </View>

        {/* Grille des 4 statistiques */}
        <View style={styles.grilleStats}>
          {statsMatchs.map((stat) => (
            <View key={stat.id} style={styles.carteStat}>
              <Text style={styles.statValeur}>{stat.valeur}</Text>
              <Text style={styles.statLabel}>{stat.label}</Text>
            </View>
          ))}
        </View>

        {/* Bloc simulation (interface uniquement) */}
        <View style={styles.blocSimulation}>
          <Text style={styles.titreBloc}>Simuler un match</Text>
          <Text style={styles.details}>
            Choisissez deux équipes (7 joueurs minimum dont 1 gardien).
          </Text>

          <View style={styles.ligneEquipes}>
            <View style={styles.champEquipe}>
              <Text style={styles.champLabel}>Domicile</Text>
              <Text style={styles.champValeur}>Paris FC</Text>
            </View>

            <Text style={styles.vs}>VS</Text>

            <View style={styles.champEquipe}>
              <Text style={styles.champLabel}>Extérieur</Text>
              <Text style={styles.champValeur}>Lyon United</Text>
            </View>
          </View>

          <TouchableOpacity style={styles.bouton} activeOpacity={0.8}>
            <Text style={styles.boutonTexte}>Lancer la simulation</Text>
          </TouchableOpacity>
        </View>

        {/* Liste des derniers matchs */}
        <Text style={styles.titreSection}>Derniers matchs joués</Text>
        {derniersMatchs.map((match) => {
          // On choisit le texte et la couleur du badge selon le score
          let resultat = "Match nul";
          let styleBadge = styles.badgeNeutre;
          let styleTexte = styles.texteNeutre;

          if (match.scoreDom > match.scoreExt) {
            resultat = "Victoire";
            styleBadge = styles.badgeVert;
            styleTexte = styles.texteVert;
          } else if (match.scoreDom < match.scoreExt) {
            resultat = "Défaite";
            styleBadge = styles.badgeRouge;
            styleTexte = styles.texteRouge;
          }

          return (
            <View key={match.id} style={styles.carteMatch}>
              <View style={styles.ligneScore}>
                <Text style={styles.nomEquipe}>{match.domicile}</Text>
                <Text style={styles.score}>
                  {match.scoreDom} - {match.scoreExt}
                </Text>
                <Text style={styles.nomEquipe}>{match.exterieur}</Text>
              </View>

              <View style={styles.basMatch}>
                <Text style={styles.details}>{match.date}</Text>
                <View style={[styles.badge, styleBadge]}>
                  <Text style={styleTexte}>{resultat}</Text>
                </View>
              </View>
            </View>
          );
        })}
      </ScrollView>
    </SafeAreaView>
  );
}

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
  grilleStats: {
    flexDirection: "row",
    flexWrap: "wrap",
    justifyContent: "space-between",
    gap: 10,
  },
  carteStat: {
    width: "48%",
    backgroundColor: "#ffffff",
    padding: 14,
    borderRadius: 14,
    borderWidth: 1,
    borderColor: "#e4ebe6",
  },
  statValeur: {
    fontSize: 24,
    fontWeight: "bold",
    color: "#14251d",
  },
  statLabel: {
    fontSize: 13,
    color: "#6b7a72",
    marginTop: 2,
  },
  blocSimulation: {
    backgroundColor: "#ffffff",
    padding: 16,
    borderRadius: 14,
    borderWidth: 1,
    borderColor: "#e4ebe6",
    gap: 12,
  },
  titreBloc: {
    fontSize: 17,
    fontWeight: "bold",
    color: "#14251d",
  },
  ligneEquipes: {
    flexDirection: "row",
    alignItems: "center",
    gap: 8,
  },
  champEquipe: {
    flex: 1,
    backgroundColor: "#f4f7f5",
    padding: 10,
    borderRadius: 10,
    borderWidth: 1,
    borderColor: "#e4ebe6",
  },
  champLabel: {
    fontSize: 11,
    color: "#6b7a72",
  },
  champValeur: {
    fontSize: 14,
    fontWeight: "bold",
    color: "#14251d",
    marginTop: 2,
  },
  vs: {
    fontSize: 13,
    fontWeight: "bold",
    color: "#6b7a72",
  },
  bouton: {
    backgroundColor: "#08794b",
    paddingVertical: 12,
    borderRadius: 12,
    alignItems: "center",
  },
  boutonTexte: {
    color: "#ffffff",
    fontSize: 15,
    fontWeight: "bold",
  },
  titreSection: {
    fontSize: 18,
    fontWeight: "bold",
    color: "#14251d",
    marginTop: 6,
  },
  carteMatch: {
    backgroundColor: "#ffffff",
    padding: 14,
    borderRadius: 14,
    borderWidth: 1,
    borderColor: "#e4ebe6",
    gap: 10,
  },
  ligneScore: {
    flexDirection: "row",
    alignItems: "center",
    justifyContent: "space-between",
  },
  nomEquipe: {
    flex: 1,
    fontSize: 14,
    fontWeight: "bold",
    color: "#14251d",
    textAlign: "center",
  },
  score: {
    fontSize: 18,
    fontWeight: "bold",
    color: "#08794b",
    paddingHorizontal: 10,
  },
  basMatch: {
    flexDirection: "row",
    alignItems: "center",
    justifyContent: "space-between",
  },
  details: {
    fontSize: 13,
    color: "#6b7a72",
  },
  badge: {
    paddingHorizontal: 10,
    paddingVertical: 4,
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
  badgeNeutre: {
    backgroundColor: "#edf1ef",
  },
  texteNeutre: {
    color: "#4d5c54",
    fontSize: 12,
    fontWeight: "bold",
  },
});
