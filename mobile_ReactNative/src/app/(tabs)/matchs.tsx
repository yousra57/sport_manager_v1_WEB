import { ScrollView, StyleSheet, Text, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";

const stats = [
  { label: "Matchs joués", mark: "M", tone: "blue" as const },
  { label: "Victoires", mark: "V", tone: "green" as const },
  { label: "Défaites", mark: "D", tone: "red" as const },
  { label: "Matchs nuls", mark: "N", tone: "gold" as const },
];

export default function MatchsScreen() {
  return (
    <SafeAreaView style={styles.safeArea} edges={["top", "left", "right"]}>
      <ScrollView
        contentContainerStyle={styles.content}
        showsVerticalScrollIndicator={false}
      >
        <View style={styles.pageHeader}>
          <Text style={styles.eyebrow}>SAISON</Text>
          <Text style={styles.title}>Mes matchs</Text>
          <Text style={styles.description}>
            Retrouve les résultats du club et prépare tes prochaines rencontres.
          </Text>
        </View>

        <View style={styles.statsGrid}>
          {stats.map((stat) => (
            <View key={stat.label} style={styles.statCard}>
              <View style={[styles.statMark, styles[`${stat.tone}Mark`]]}>
                <Text style={[styles.statMarkText, styles[`${stat.tone}Text`]]}>
                  {stat.mark}
                </Text>
              </View>
              <View style={styles.statCopy}>
                <Text style={styles.statValue}>—</Text>
                <Text style={styles.statLabel}>{stat.label}</Text>
              </View>
            </View>
          ))}
        </View>

        <View style={[styles.panel, styles.simulatorPanel]}>
          <View style={styles.panelHeader}>
            <View style={styles.panelIcon}>
              <Text style={styles.panelIconText}>⚽</Text>
            </View>
            <View style={styles.panelHeadingCopy}>
              <Text style={styles.panelTitle}>Simuler un match</Text>
              <Text style={styles.panelDescription}>
                Choisis deux équipes pour générer un résultat.
              </Text>
            </View>
          </View>

          <View style={styles.teamSelection}>
            <View style={styles.teamPicker}>
              <Text style={styles.fieldLabel}>À DOMICILE</Text>
              <View style={styles.selectPlaceholder}>
                <Text style={styles.selectText}>Sélectionner une équipe</Text>
                <Text style={styles.selectChevron}>⌄</Text>
              </View>
            </View>

            <View style={styles.versusRow}>
              <View style={styles.versusLine} />
              <Text style={styles.versusText}>VS</Text>
              <View style={styles.versusLine} />
            </View>

            <View style={styles.teamPicker}>
              <Text style={styles.fieldLabel}>À L’EXTÉRIEUR</Text>
              <View style={styles.selectPlaceholder}>
                <Text style={styles.selectText}>Sélectionner une équipe</Text>
                <Text style={styles.selectChevron}>⌄</Text>
              </View>
            </View>
          </View>

          <View style={styles.simulateButton}>
            <Text style={styles.simulateButtonText}>Lancer la simulation</Text>
          </View>
          <Text style={styles.simulatorNote}>
            Le simulateur sera actif lorsque les équipes seront disponibles dans l’application.
          </Text>
        </View>

        <View style={styles.panel}>
          <View style={styles.historyHeader}>
            <View style={[styles.panelIcon, styles.historyIcon]}>
              <Text style={styles.historyIconText}>↺</Text>
            </View>
            <View style={styles.panelHeadingCopy}>
              <Text style={styles.panelTitle}>Derniers matchs joués</Text>
              <Text style={styles.panelDescription}>Les résultats récents du club.</Text>
            </View>
            <Text style={styles.seeAll}>Voir tout</Text>
          </View>

          <View style={styles.emptyHistory}>
            <View style={styles.emptyBall}>
              <Text style={styles.emptyBallText}>⚽</Text>
            </View>
            <Text style={styles.emptyTitle}>Aucun match pour le moment</Text>
            <Text style={styles.emptyDescription}>
              Les résultats de tes équipes apparaîtront ici après les premiers matchs.
            </Text>
          </View>
        </View>
      </ScrollView>
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  safeArea: {
    flex: 1,
    backgroundColor: "#f6f8f6",
  },
  content: {
    paddingHorizontal: 20,
    paddingTop: 16,
    paddingBottom: 28,
    gap: 20,
  },
  pageHeader: {
    gap: 5,
  },
  eyebrow: {
    color: "#08794b",
    fontSize: 11,
    fontWeight: "800",
    letterSpacing: 1.5,
  },
  title: {
    color: "#14251d",
    fontSize: 30,
    lineHeight: 36,
    fontWeight: "800",
    letterSpacing: -1,
  },
  description: {
    maxWidth: 330,
    color: "#65736b",
    fontSize: 14,
    lineHeight: 20,
  },
  statsGrid: {
    flexDirection: "row",
    flexWrap: "wrap",
    gap: 10,
  },
  statCard: {
    width: "48%",
    minHeight: 78,
    flexGrow: 1,
    flexBasis: "45%",
    flexDirection: "row",
    alignItems: "center",
    gap: 11,
    padding: 11,
    borderWidth: 1,
    borderColor: "#e8eee9",
    borderRadius: 16,
    backgroundColor: "#ffffff",
  },
  statMark: {
    width: 40,
    height: 40,
    borderRadius: 12,
    alignItems: "center",
    justifyContent: "center",
  },
  blueMark: { backgroundColor: "#eaf2fc" },
  greenMark: { backgroundColor: "#e1f9ed" },
  redMark: { backgroundColor: "#fff0ed" },
  goldMark: { backgroundColor: "#feffdf" },
  statMarkText: {
    fontSize: 15,
    fontWeight: "800",
  },
  blueText: { color: "#238291" },
  greenText: { color: "#2d9728" },
  redText: { color: "#97322d" },
  goldText: { color: "#9c8b20" },
  statCopy: {
    flex: 1,
  },
  statValue: {
    color: "#14251d",
    fontSize: 21,
    lineHeight: 24,
    fontWeight: "800",
  },
  statLabel: {
    marginTop: 2,
    color: "#65736b",
    fontSize: 11,
    fontWeight: "600",
  },
  panel: {
    padding: 16,
    borderWidth: 1,
    borderColor: "#e5ece7",
    borderRadius: 18,
    backgroundColor: "#ffffff",
  },
  simulatorPanel: {
    borderColor: "#d8efdf",
    backgroundColor: "#eaffead5",
  },
  panelHeader: {
    flexDirection: "row",
    alignItems: "center",
    gap: 11,
  },
  panelIcon: {
    width: 40,
    height: 40,
    borderRadius: 12,
    alignItems: "center",
    justifyContent: "center",
    backgroundColor: "#d8f1e2",
  },
  panelIconText: {
    fontSize: 20,
  },
  panelHeadingCopy: {
    flex: 1,
    gap: 3,
  },
  panelTitle: {
    color: "#142b45",
    fontSize: 16,
    fontWeight: "800",
  },
  panelDescription: {
    color: "#65736b",
    fontSize: 12,
    lineHeight: 17,
  },
  teamSelection: {
    marginTop: 19,
    gap: 12,
  },
  teamPicker: {
    gap: 7,
  },
  fieldLabel: {
    color: "#526258",
    fontSize: 10,
    fontWeight: "800",
    letterSpacing: 0.8,
  },
  selectPlaceholder: {
    minHeight: 46,
    flexDirection: "row",
    alignItems: "center",
    justifyContent: "space-between",
    paddingHorizontal: 12,
    borderWidth: 1,
    borderColor: "#d9e2dc",
    borderRadius: 10,
    backgroundColor: "#ffffff",
  },
  selectText: {
    color: "#89948d",
    fontSize: 13,
  },
  selectChevron: {
    color: "#65736b",
    fontSize: 19,
    lineHeight: 21,
  },
  versusRow: {
    flexDirection: "row",
    alignItems: "center",
    justifyContent: "center",
    gap: 10,
  },
  versusLine: {
    width: 35,
    height: 1,
    backgroundColor: "#bfd7c7",
  },
  versusText: {
    color: "#89948d",
    fontSize: 11,
    fontWeight: "800",
  },
  simulateButton: {
    minHeight: 46,
    alignItems: "center",
    justifyContent: "center",
    marginTop: 17,
    borderRadius: 10,
    backgroundColor: "#08794b",
    opacity: 0.58,
  },
  simulateButtonText: {
    color: "#ffffff",
    fontSize: 14,
    fontWeight: "800",
  },
  simulatorNote: {
    marginTop: 9,
    color: "#65736b",
    fontSize: 11,
    lineHeight: 16,
    textAlign: "center",
  },
  historyHeader: {
    flexDirection: "row",
    alignItems: "center",
    gap: 10,
  },
  historyIcon: {
    backgroundColor: "#feffdf",
  },
  historyIconText: {
    color: "#9c8b20",
    fontSize: 24,
    fontWeight: "700",
  },
  seeAll: {
    color: "#08794b",
    fontSize: 11,
    fontWeight: "700",
  },
  emptyHistory: {
    alignItems: "center",
    paddingTop: 24,
    paddingBottom: 9,
  },
  emptyBall: {
    width: 54,
    height: 54,
    alignItems: "center",
    justifyContent: "center",
    borderRadius: 27,
    backgroundColor: "#f2f7f4",
  },
  emptyBallText: {
    fontSize: 27,
  },
  emptyTitle: {
    marginTop: 11,
    color: "#14251d",
    fontSize: 14,
    fontWeight: "700",
    textAlign: "center",
  },
  emptyDescription: {
    maxWidth: 250,
    marginTop: 5,
    color: "#7b867f",
    fontSize: 12,
    lineHeight: 17,
    textAlign: "center",
  },
});
