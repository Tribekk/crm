export default {
  setCrmBoards: (state, value) => state.crmBoards = value,
  setDepartments: (state, value) => state.departments = value,
  addSipuniCall: (state, value) => {
    const calls = state.sipuni.calls
    if (calls.find(call => call.callId === value.callId)) return
    calls.push(value)
  },
  deleteSipuniCall: (state, value) => {
    const calls = state.sipuni.calls
    const i = calls.findIndex(call => call.callId === value.callId)
    if (i === -1) return
    calls.splice(i, 1)
  },
};
