import type { Question } from '../types';

interface QuestionCardProps {
  question: Question;
  selectedChoiceId: number | null;
  onSelect: (choiceId: number) => void;
}

export function QuestionCard({ question, selectedChoiceId, onSelect }: QuestionCardProps) {
  return (
    <div className="question-card">
      <h2 className="question-card__body">{question.body}</h2>
      <ul className="question-card__choices">
        {question.choices.map((choice) => {
          const selected = choice.id === selectedChoiceId;
          return (
            <li key={choice.id}>
              <button
                type="button"
                className={`choice ${selected ? 'choice--selected' : ''}`}
                aria-pressed={selected}
                onClick={() => onSelect(choice.id)}
              >
                {choice.body}
              </button>
            </li>
          );
        })}
      </ul>
    </div>
  );
}
