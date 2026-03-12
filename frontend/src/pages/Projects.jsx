import { useState, useEffect } from 'react'
import { projects } from '../services/api'

const statusColors = { planning: 'bg-gray-100 text-gray-700', active: 'bg-green-100 text-green-700', paused: 'bg-yellow-100 text-yellow-700', completed: 'bg-blue-100 text-blue-700' }

export default function Projects() {
  const [list, setList] = useState([])
  useEffect(() => { projects.list().then(r => setList(r.data.data || r.data || [])).catch(() => {}) }, [])

  return (
    <div>
      <h2 className="text-2xl font-bold mb-6">Proyectos</h2>
      <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
        {list.map(p => (
          <div key={p.id} className="bg-white rounded-xl shadow-sm p-5">
            <div className="flex justify-between items-start">
              <div>
                <h3 className="font-bold text-lg">{p.name}</h3>
                <p className="text-sm text-gray-500">{p.client}</p>
              </div>
              <span className={`text-xs px-3 py-1 rounded-full ${statusColors[p.status] || 'bg-gray-100'}`}>{p.status}</span>
            </div>
            <div className="mt-4 grid grid-cols-3 gap-2 text-sm">
              <div className="p-2 bg-gray-50 rounded"><p className="text-gray-400 text-xs">Presupuesto</p><p className="font-medium">€{(p.budget_cents / 100).toFixed(0)}</p></div>
              <div className="p-2 bg-gray-50 rounded"><p className="text-gray-400 text-xs">Tarifa/h</p><p className="font-medium">€{((p.hourly_rate_cents || 0) / 100).toFixed(0)}</p></div>
              <div className="p-2 bg-gray-50 rounded"><p className="text-gray-400 text-xs">Deadline</p><p className="font-medium">{p.deadline ? new Date(p.deadline).toLocaleDateString('es-ES') : '—'}</p></div>
            </div>
          </div>
        ))}
      </div>
    </div>
  )
}
