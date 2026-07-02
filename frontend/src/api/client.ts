import type { DiagnoseResult, Question } from '../types';

// Docker/ローカルどちらでも動くよう、環境変数で API のベースURLを切り替える
const API_BASE_URL = import.meta.env.VITE_API_BASE_URL ?? 'http://localhost:8000';

async function request<T>(path: string, init?: RequestInit): Promise<T> {
  const response = await fetch(`${API_BASE_URL}/api${path}`, {
    headers: {
      'Content-Type': 'application/json',
      Accept: 'application/json',
      ...init?.headers,
    },
    ...init,
  });

  if (!response.ok) {
    throw new Error(`APIリクエストに失敗しました (${response.status})`);
  }

  return response.json() as Promise<T>;
}

/** 10問の質問と選択肢を取得する */
export async function fetchQuestions(): Promise<Question[]> {
  const json = await request<{ data: Question[] }>('/questions');
  return json.data;
}

/** 回答（選択肢IDの配列）を送信し、診断結果を取得する */
export async function postDiagnose(choiceIds: number[]): Promise<DiagnoseResult> {
  return request<DiagnoseResult>('/diagnose', {
    method: 'POST',
    body: JSON.stringify({ choiceIds }),
  });
}
