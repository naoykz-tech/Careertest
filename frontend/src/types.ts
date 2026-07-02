// APIレスポンスに対応する型定義

export interface Choice {
  id: number;
  body: string;
}

export interface Question {
  id: number;
  body: string;
  choices: Choice[];
}

/** 5パラメータ（診断結果のスコア） */
export interface Params {
  communication: number;
  persistence: number;
  action: number;
  solving: number;
  cooperation: number;
}

export interface Occupation {
  name: string;
  description: string;
}

export interface DiagnoseResult {
  params: Params;
  occupation: Occupation;
}

/** パラメータのキーと日本語ラベルの対応（グラフ描画などで使用） */
export const PARAM_LABELS: Record<keyof Params, string> = {
  communication: 'コミュニケーション力',
  persistence: '継続力',
  action: '行動力',
  solving: '解決力',
  cooperation: '協調性',
};
