import Constants from "expo-constants";
import { Platform } from "react-native";

export type Coach = {
  id_coach: number;
  identifiant: string;
  nom: string;
};

export type SessionCoach = {
  coach: Coach;
  jeton: string;
  type_jeton: string;
  expire_a: string;
};

type ReponseApi<T> = {
  success: boolean;
  data?: T;
  message?: string;
};

// Détermine l'adresse de l'API selon l'environnement (web, émulateur ou téléphone Expo Go)
function obtenirUrlApi(): string {
  const urlEnv = process.env.EXPO_PUBLIC_API_URL?.trim();
  if (urlEnv) {
    return urlEnv.replace(/\/+$/, "");
  }

  if (Platform.OS === "web") {
    return "http://localhost:8001";
  }

  const hostUri = Constants.expoConfig?.hostUri;
  if (hostUri) {
    const hote = hostUri.split(":")[0];
    if (hote) {
      return `http://${hote}:8001`;
    }
  }

  if (Platform.OS === "android") {
    return "http://10.0.2.2:8001";
  }

  return "http://localhost:8001";
}

export const API_URL = obtenirUrlApi();

async function envoyerRequeteAuth(
  chemin: string,
  corps: Record<string, string>
): Promise<SessionCoach> {
  let response: Response;

  try {
    response = await fetch(`${API_URL}${chemin}`, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(corps),
    });
  } catch {
    throw new Error("Impossible de contacter le serveur. Vérifiez votre connexion.");
  }

  let json: ReponseApi<SessionCoach> | null = null;
  try {
    json = (await response.json()) as ReponseApi<SessionCoach>;
  } catch {
    json = null;
  }

  if (!response.ok || !json?.success || !json.data) {
    throw new Error(json?.message ?? `Erreur serveur (HTTP ${response.status})`);
  }

  return json.data;
}

export async function connecterCoach(
  identifiant: string,
  motDePasse: string
): Promise<SessionCoach> {
  return envoyerRequeteAuth("/api/coach/connexion", {
    identifiant: identifiant.trim(),
    mot_de_passe: motDePasse,
  });
}

export async function inscrireCoach(
  nom: string,
  identifiant: string,
  motDePasse: string
): Promise<SessionCoach> {
  return envoyerRequeteAuth("/api/coach/inscription", {
    nom: nom.trim(),
    identifiant: identifiant.trim(),
    mot_de_passe: motDePasse,
  });
}
