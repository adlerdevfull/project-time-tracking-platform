import { useState, useEffect } from 'react'
import { timeEntries } from '../services/api'
import { Clock, CheckCircle } from 'lucide-react'

export default function TimeTracking() {
  const [list, setList] = useState([])
  const load = () => timeEntries.list().then(r => setList(r.data.data || r.data || [])).catch(() => {})
  useEffect(() => { load() }, [])

  const approve = async (id) => { await timeEntries.approve(id); load() }

  const totalMinutes = list.reduce((s, e) => s + (e.minutes || 0), 0)

  return (
    <div>
      <div className="flex items-center justify-between mb-6">
        <h2 className="text-2xl font-bold">Control de Tiempo</h2>
        <div className="bg-white rounded-lg px-4 py-2 shadow-sm">
          <span className="text-sm text-gray-500">Total: </span>
          <span className="font-bold">{Math.floor(totalMinutes / 60)}h {totalMinutes % 60}m</span>
        </div>
      </div>
      <div className="space-y-3">
        {list.map(entry => (
          <div key={entry.id} className="bg-white rounded-xl shadow-sm p-4 flex items-center justify-between">
            <div className="flex items-center gap-3">
              <Clock size={18} className="text-gray-400" />
              <div>
                <p className="font-medium text-sm">{entry.description || 'Sin descripción'}</p>
                <p className="text-xs text-gray-400">{entry.date} • Tarea #{entry.task_id}</p>
              </div>
            </div>
            <div className="flex items-center gap-3">
              <span className="font-bold">{Math.floor(entry.minutes / 60)}h {entry.minutes % 60}m</span>
              <span className={`text-xs px-2 py-1 rounded-full ${entry.approval_status === 'approved' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700'}`}>
                {entry.approval_status}
              </span>
              {entry.approval_status === 'pending' && (
                <button onClick={() => approve(entry.id)} className="text-green-600 hover:text-green-800"><CheckCircle size={18} /></button>
              )}
            </div>
          </div>
        ))}
      </div>
    </div>
  )
}
