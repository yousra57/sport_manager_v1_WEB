import { ScrollView, StyleSheet, Text, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";

const stats = [
  { label: "Équipes", icon: "É", tone: "green" as const },
  { label: "Joueurs", icon: "J", tone: "blue" as const },
  { label: "Blessés", icon: "+", tone: "red" as const },
  { label: "Matchs joués", icon: "M", tone: "gold" as const },
];

function SectionTitle({ title, linkLabel }: { title: string; linkLabel: string }) {
  return (
    <View style={styles.sectionHeading}>
      <Text style={styles.sectionTitle}>{title}</Text>
      <Text style={styles.sectionLink}>{linkLabel}</Text>
    </View>
  );
}

export default function HomeScreen() {
  return (
    <SafeAreaView style={styles.safeArea} edges={["top", "left", "right"]}>
      <ScrollView
        contentContainerStyle={styles.content}
        showsVerticalScrollIndicator={false}
      >
        <View style={styles.topBar}>
          <View style={styles.brandMark}>
            <Text style={styles.brandBall}>⚽</Text>
          </View>
          <Text style={styles.brandName}>
            Sport <Text style={styles.brandNameAccent}>Manager</Text>
          </Text>
          <View style={styles.coachBadge}>
            <Text style={styles.coachInitial}>C</Text>
          </View>
        </View>

        <View style={styles.hero}>
          <View style={styles.heroTop}>
            <View style={styles.heroCopy}>
              <Text style={styles.eyebrow}>ESPACE COACH</Text>
              <Text style={styles.heroTitle}>Bonjour, coach !</Text>
              <Text style={styles.heroDescription}>
                Retrouvez ici le résumé de votre club et de votre effectif.
              </Text>
            </View>
            <View style={styles.heroBall}>
              <Text style={styles.heroBallText}>⚽</Text>
            </View>
          </View>

          <View style={styles.quickActions}>
            <View style={[styles.actionChip, styles.actionPrimary]}>
              <Text style={styles.actionPlus}>＋</Text>
              <Text style={styles.actionPrimaryText}>Ajouter un joueur</Text>
            </View>
            <View style={[styles.actionChip, styles.actionSecondary]}>
              <Text style={styles.actionSecondaryText}>Créer une équipe</Text>
            </View>
            <View style={[styles.actionChip, styles.actionDark]}>
              <Text style={styles.actionDarkText}>Simuler un match</Text>
            </View>
          </View>
        </View>

        <View style={styles.statsGrid}>
          {stats.map((stat) => (
            <View key={stat.label} style={styles.statCard}>
              <View style={[styles.statIcon, styles[`${stat.tone}Icon`]]}>
                <Text style={[styles.statIconText, styles[`${stat.tone}Text`]]}>
                  {stat.icon}
                </Text>
              </View>
              <View style={styles.statCopy}>
                <Text style={styles.statValue}>—</Text>
                <Text style={styles.statLabel}>{stat.label}</Text>
              </View>
            </View>
          ))}
        </View>

        <View style={styles.section}>
          <SectionTitle title="Mes équipes" linkLabel="Voir tout" />
          <View style={styles.emptyCard}>
            <View style={[styles.listIcon, styles.teamListIcon]}>
              <Text style={styles.teamListIconText}>É</Text>
            </View>
            <View style={styles.emptyCopy}>
              <Text style={styles.emptyTitle}>Vos équipes apparaîtront ici</Text>
              <Text style={styles.emptyDescription}>
                Les informations du club seront affichées ici.
              </Text>
            </View>
            <Text style={styles.chevron}>›</Text>
          </View>
        </View>

        <View style={styles.section}>
          <SectionTitle title="Joueurs blessés" linkLabel="Voir tout" />
          <View style={styles.emptyCard}>
            <View style={[styles.listIcon, styles.injuryListIcon]}>
              <Text style={styles.injuryListIconText}>+</Text>
            </View>
            <View style={styles.emptyCopy}>
              <Text style={styles.emptyTitle}>Aucun joueur affiché</Text>
              <Text style={styles.emptyDescription}>
                Les blessures de votre effectif seront résumées ici.
              </Text>
            </View>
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
    paddingTop: 8,
    paddingBottom: 28,
    gap: 22,
  },
  topBar: {
    minHeight: 44,
    flexDirection: "row",
    alignItems: "center",
  },
  brandMark: {
    width: 34,
    height: 34,
    borderRadius: 11,
    alignItems: "center",
    justifyContent: "center",
    backgroundColor: "#e4f3e8",
  },
  brandBall: {
    fontSize: 19,
  },
  brandName: {
    marginLeft: 9,
    fontSize: 16,
    fontWeight: "800",
    color: "#14251d",
    letterSpacing: -0.4,
  },
  brandNameAccent: {
    color: "#08794b",
  },
  coachBadge: {
    marginLeft: "auto",
    width: 36,
    height: 36,
    borderRadius: 18,
    alignItems: "center",
    justifyContent: "center",
    backgroundColor: "#e5ece7",
  },
  coachInitial: {
    color: "#176443",
    fontWeight: "800",
    fontSize: 14,
  },
  hero: {
    padding: 18,
    borderWidth: 1,
    borderColor: "#d9eddf",
    borderRadius: 22,
    backgroundColor: "#eaffead5",
    gap: 18,
  },
  heroTop: {
    flexDirection: "row",
    alignItems: "flex-start",
    gap: 8,
  },
  heroCopy: {
    flex: 1,
  },
  eyebrow: {
    color: "#08794b",
    fontSize: 11,
    fontWeight: "800",
    letterSpacing: 1.4,
  },
  heroTitle: {
    marginTop: 6,
    color: "#14251d",
    fontSize: 27,
    lineHeight: 32,
    fontWeight: "800",
    letterSpacing: -1,
  },
  heroDescription: {
    marginTop: 7,
    maxWidth: 260,
    color: "#65736b",
    fontSize: 14,
    lineHeight: 20,
  },
  heroBall: {
    width: 52,
    height: 52,
    borderRadius: 26,
    alignItems: "center",
    justifyContent: "center",
    backgroundColor: "#ffffffb8",
  },
  heroBallText: {
    fontSize: 29,
  },
  quickActions: {
    gap: 9,
  },
  actionChip: {
    minHeight: 43,
    flexDirection: "row",
    alignItems: "center",
    justifyContent: "center",
    gap: 7,
    borderWidth: 1,
    borderRadius: 11,
    paddingHorizontal: 12,
  },
  actionPrimary: {
    borderColor: "#2b8f51",
    backgroundColor: "#2b8f51",
  },
  actionPrimaryText: {
    color: "#ffffff",
    fontSize: 14,
    fontWeight: "700",
  },
  actionPlus: {
    color: "#ffffff",
    fontSize: 19,
    lineHeight: 21,
    fontWeight: "600",
  },
  actionSecondary: {
    borderColor: "#b8ddc7",
    backgroundColor: "#ffffff",
  },
  actionSecondaryText: {
    color: "#176443",
    fontSize: 14,
    fontWeight: "700",
  },
  actionDark: {
    borderColor: "#142b45",
    backgroundColor: "#142b45",
  },
  actionDarkText: {
    color: "#ffffff",
    fontSize: 14,
    fontWeight: "700",
  },
  statsGrid: {
    flexDirection: "row",
    flexWrap: "wrap",
    gap: 10,
  },
  statCard: {
    width: "48%",
    minHeight: 84,
    flexGrow: 1,
    flexBasis: "45%",
    flexDirection: "row",
    alignItems: "center",
    gap: 11,
    padding: 12,
    borderWidth: 1,
    borderColor: "#e8eee9",
    borderRadius: 16,
    backgroundColor: "#ffffff",
  },
  statIcon: {
    width: 42,
    height: 42,
    borderRadius: 13,
    alignItems: "center",
    justifyContent: "center",
  },
  greenIcon: { backgroundColor: "#e4f3e8" },
  blueIcon: { backgroundColor: "#eaf2fc" },
  redIcon: { backgroundColor: "#fceaea" },
  goldIcon: { backgroundColor: "#fff3df" },
  statIconText: {
    fontSize: 16,
    fontWeight: "800",
  },
  greenText: { color: "#176443" },
  blueText: { color: "#2863a8" },
  redText: { color: "#a83232" },
  goldText: { color: "#b9671e" },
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
  section: {
    gap: 11,
  },
  sectionHeading: {
    flexDirection: "row",
    alignItems: "center",
    justifyContent: "space-between",
  },
  sectionTitle: {
    color: "#14251d",
    fontSize: 17,
    fontWeight: "800",
    letterSpacing: -0.3,
  },
  sectionLink: {
    color: "#08794b",
    fontSize: 12,
    fontWeight: "700",
  },
  emptyCard: {
    minHeight: 78,
    flexDirection: "row",
    alignItems: "center",
    gap: 12,
    paddingHorizontal: 13,
    paddingVertical: 12,
    borderWidth: 1,
    borderColor: "#e7ece8",
    borderRadius: 15,
    backgroundColor: "#ffffff",
  },
  listIcon: {
    width: 40,
    height: 40,
    borderRadius: 12,
    alignItems: "center",
    justifyContent: "center",
  },
  teamListIcon: { backgroundColor: "#e4f3e8" },
  injuryListIcon: { backgroundColor: "#fceaea" },
  teamListIconText: {
    color: "#176443",
    fontSize: 15,
    fontWeight: "800",
  },
  injuryListIconText: {
    color: "#a83232",
    fontSize: 22,
    fontWeight: "700",
  },
  emptyCopy: {
    flex: 1,
    gap: 3,
  },
  emptyTitle: {
    color: "#14251d",
    fontSize: 13,
    fontWeight: "700",
  },
  emptyDescription: {
    color: "#7b867f",
    fontSize: 11,
    lineHeight: 16,
  },
  chevron: {
    color: "#97a49b",
    fontSize: 25,
    lineHeight: 28,
  },
});
