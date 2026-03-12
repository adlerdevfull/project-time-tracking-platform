import { useState, useEffect } from 'react'
import { tasks } from '../services/api'
import { ArrowRight } from 'lucide-react'

const columns = ['pending', 'in_progress', 'completed']
const colLabels = { pending: '📋 Pendiente', in_progress: '🔄 En Progreso', completed: '✅ Completada' }
const priorityColors = { critical: 'border-l-red-500', high: 'border-l-orange-500', medium: 'border-l-blue-500', low: 'border-l-gray-300' }
const transitions = { pending: 'start', in_progress: 'complete' }

export default function Tasks() {
  const [list, setList] = useState([])
  const load = () => tasks.list().then(r => setList(r.data.data || r.data || [])).catch(() => {})
  useEffect(() => { load() }, [])

  const advance = async (id, status) => { const t = transitions[status]; if (t) { await tasks.transition(id, t); load() } }

  return (
    <div>
      <h2 className="text-2xl font-bold mb-6">Tareas (Kanban)</h2>
      <div className="grid grid-cols-3 gap-4">
        {columns.map(col => (
          <div key={col} className="bg-gray-100 rounded-xl p-4">
            <h3 className="font-semibold mb-3 text-sm">{colLabels[col]} ({list.filter(t => t.status === col).length})</h3>
            <div className="space-y-2">
              {list.filter(t => t.status === col).map(task => (
                <div key={task.id} className={`bg-white rounded-lg p-3 shadow-sm border-l-4 ${priorityColors[task.priority] || 'border-l-gray-200'}`}>
                  <p className="font-medium text-sm">{task.title}</p>
                  <p className="text-xs text-gray-400 mt-1">{task.priority} • {task.estimated_minutes ? `${task.estimated_minutes}min` : '—'}</p>
                  {transitions[task.status] && (
                    <button onClick={() => advance(task.id, task.status)} className="mt-2 flex items-center gap-1 text-xs text-blue-600 hover:text-blue-800">
                      <ArrowRight size={12} /> Avanzar
                    </button>
                  )}
                </div>
              ))}
            </div>
          </div>
        ))}
      </div>
    </div>
  )
}
