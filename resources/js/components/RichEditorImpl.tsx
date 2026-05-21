import { CKEditor } from '@ckeditor/ckeditor5-react';
import ClassicEditor from '@ckeditor/ckeditor5-build-classic';
import { useEffect, useRef } from 'react';

// تطبیقِ تایپ بین buildِ Classic و wrapperِ React.
// eslint-disable-next-line @typescript-eslint/no-explicit-any
const ClassicEditorAny: any = ClassicEditor;

interface Props {
  value: string;
  onChange: (v: string) => void;
  placeholder?: string;
  disabled?: boolean;
  minHeight?: number;
  compact?: boolean;
  bare?: boolean;
}

export function RichEditorImpl({
  value,
  onChange,
  placeholder,
  disabled,
  minHeight = 120,
  compact = false,
  bare = false,
}: Props) {
  const containerRef = useRef<HTMLDivElement | null>(null);

  useEffect(() => {
    const el = containerRef.current;
    if (!el) return;
    el.style.setProperty('--rte-min-h', `${minHeight}px`);
  }, [minHeight]);

  const toolbar = compact
    ? ['bold', 'italic', '|', 'bulletedList', 'numberedList', '|', 'undo', 'redo']
    : ['heading', '|', 'bold', 'italic', 'link', '|', 'bulletedList', 'numberedList', 'blockQuote', '|', 'undo', 'redo'];

  return (
    <div className={bare ? 'rte rte-bare' : 'rte'} ref={containerRef}>
      <CKEditor
        editor={ClassicEditorAny}
        disabled={disabled}
        data={value || ''}
        onChange={(_event, editor) => {
          onChange(editor.getData());
        }}
        config={{
          language: { ui: 'fa', content: 'fa' },
          placeholder: placeholder ?? '',
          toolbar,
        }}
      />
    </div>
  );
}
